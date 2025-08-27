<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\AI\OrderNLP;
use App\Models\{User, Company, Order, OrderItem, Message};
use App\Enums\{UserRole, OrderStatus};
use Twilio\Rest\Client as Twilio;

class TwilioWhatsAppController extends Controller
{
    public function incoming(Request $req, OrderNLP $nlp)
    {
        // Twilio manda form-urlencoded
        $body       = (string)$req->input('Body', '');
        $from       = (string)$req->input('From', ''); // "whatsapp:+39..."
        $to         = (string)$req->input('To', '');   // il tuo numero WA Twilio
        $profile    = (string)$req->input('ProfileName', '');
        $waId       = (string)$req->input('WaId', ''); // numero nudo
        $messageSid = (string)$req->input('MessageSid', '');

        if ($body === '' || $from === '' || $messageSid === '') {
            return response('Bad Request', 400);
        }

        // Idempotenza a livello Order e Message
        if (Order::where('message_sid', $messageSid)->exists()
            || Message::where('channel','whatsapp')->where('provider_message_id',$messageSid)->exists()) {
            return response('OK', 200);
        }

        // Risolvi o crea l'utente "customer" in base al numero (grezzo ma efficace)
        $customer = User::firstOrCreate(
            ['email' => $this->emailFromPhone($from)], // placeholder email
            [
                'name'       => $profile ?: $from,
                'password'   => bcrypt(str()->random(32)),
                'role'       => UserRole::customer,
                'company_id' => null,
            ]
        );

        // Registra il messaggio INBOUND
        $messageIn = Message::create([
            'user_id'              => $customer->id,
            'direction'            => 'in',
            'channel'              => 'whatsapp',
            'provider_message_id'  => $messageSid,
            'from'                 => $from,
            'to'                   => $to,
            'body'                 => $body,
            'payload'              => $req->all(),
            'status'               => 'received',
        ]);

        // Scegli la company: per ora (semplice) -> by DEFAULT_COMPANY_ID o match su numero "to"
        $company = $this->resolveCompany($to);
        if (!$company) {
            // fallback estremo
            $company = Company::first();
        }

        // (opzionale) passagli catalogo prodotti per migliorare l'estrazione
        $catalog = []; // es: Product::pluck('name')->all();

        // Chiamata NLP -> JSON ordine
        $parsed = $nlp->extract($body, $catalog);

        // Crea ordine + righe
        DB::transaction(function () use ($parsed, $body, $from, $profile, $messageSid, $company, &$order) {
            $order = Order::create([
                'company_id'     => $company?->id,
                'customer_phone' => $from,
                'customer_name'  => $profile ?: null,
                'message_sid'    => $messageSid,
                'raw_text'       => $body,
                'ai_payload'     => $parsed,
                'status'         => OrderStatus::received,
            ]);

            foreach (($parsed['items'] ?? []) as $it) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'name'     => $it['name'] ?? 'N/D',
                    'product_id' => null, // mappalo se vuoi
                    'quantity' => (float)($it['quantity'] ?? 1),
                    'unit'     => $it['unit'] ?? null,
                    'notes'    => $it['notes'] ?? null,
                ]);
            }
        });

        // Prepara risposta riepilogativa
        $summary = $this->summaryForWhatsApp($parsed, $order->id, $company);

        // Invia risposta OUTBOUND
        $twilio = new Twilio(config('services.twilio.sid'), config('services.twilio.auth_token'));
        $out = $twilio->messages->create($from, [
            'from' => config('services.twilio.from'),
            'body' => $summary,
            'statusCallback' => route('webhooks.twilio.whatsapp.status'),
        ]);

        // Registra il messaggio OUTBOUND
        Message::create([
            'user_id'              => $customer->id,
            'direction'            => 'out',
            'channel'              => 'whatsapp',
            'provider_message_id'  => $out->sid ?? null,
            'from'                 => config('services.twilio.from'),
            'to'                   => $from,
            'body'                 => $summary,
            'payload'              => ['twilio_sid' => $out->sid ?? null],
            'status'               => 'queued',
        ]);

        return response('OK', 200);
    }

    public function statusCallback(Request $req)
    {
        $sid    = (string)$req->input('MessageSid', '');
        $status = (string)$req->input('MessageStatus', '');

        if ($sid !== '') {
            Message::where('channel','whatsapp')
                ->where('provider_message_id',$sid)
                ->update(['status' => $status ?: null]);
        }
        return response('OK', 200);
    }

    /* ───────────────────────────────────────────────────────────────────── */

    private function summaryForWhatsApp(array $parsed, int $orderId, ?Company $company): string
    {
        if (isset($parsed['_error'])) {
            return "Ho ricevuto il tuo messaggio ma non sono riuscito a leggere bene l'ordine. "
                 . "Puoi riscriverlo in elenco? Esempio:\n"
                 . "• pomodori 3 kg\n• zucchine 5 casse (piccole)\n• lattuga 3 pz\n";
        }

        $lines = [];
        $lines[] = ($company?->name ? ("[".$company->name."] ") : "")."Ordine #{$orderId} ricevuto ✅";
        foreach (($parsed['items'] ?? []) as $it) {
            $q = isset($it['unit']) && $it['unit'] ? "{$it['quantity']} {$it['unit']}" : "{$it['quantity']}";
            $n = $it['notes'] ?? '';
            $lines[] = "• {$it['name']} — {$q}".($n ? " ({$n})" : "");
        }
        if (!empty($parsed['delivery_date'])) {
            $lines[] = "Consegna: ".$parsed['delivery_date'];
        }
        if (!empty($parsed['customer_note'])) {
            $lines[] = "Nota: ".$parsed['customer_note'];
        }
        $lines[] = "Per modifiche, rispondi a questo messaggio.";
        return implode("\n", $lines);
    }

    private function resolveCompany(?string $to): ?Company
    {
        // 1) Prova a matchare sul campo phone della company
        if ($to) {
            $c = Company::where('phone', $to)->first();
            if ($c) return $c;
        }
        // 2) Fallback su env
        $id = (int)env('DEFAULT_COMPANY_ID', 0);
        return $id ? Company::find($id) : null;
    }

    private function emailFromPhone(string $phone): string
    {
        // Twilio manda "whatsapp:+39...."
        $slug = str($phone)->replace(['whatsapp:', '+', ' '], ['', '', ''])->toString();
        return $slug.'@auto.local';
    }
}
