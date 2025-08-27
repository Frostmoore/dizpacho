<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;

class OrderNLP
{
    public function extract(string $message, array $catalog = []): array
    {
        $model = config('services.openai.model', 'gpt-4o-mini');

        $system = "Sei un parser d'ordini agroalimentari. Rispondi SOLO con JSON valido.
- Schema: { items: [{name, quantity, unit?, notes?}], delivery_date?, customer_note? }
- Normalizza le quantità numeriche (es. '3 kg' -> quantity=3, unit='kg').
- Non inventare prodotti.
- Se un prodotto appare più volte, somma le quantità.
- notes sintetiche (es. 'mature', 'verdi', 'entro le 9').";

        $catalogHint = empty($catalog) ? "" : ("\nCatalogo: ".implode(', ', array_slice($catalog, 0, 200)));

        $resp = Http::withToken(config('services.openai.key'))
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'temperature' => 0,
                'response_format' => ['type' => 'json_object'],
                'messages' => [
                    ['role'=>'system', 'content'=>$system],
                    ['role'=>'user',   'content'=>"Testo cliente:\n".$message.$catalogHint],
                ],
            ])->throw();

        $json = $resp->json('choices.0.message.content');
        $data = json_decode($json, true);

        if (!is_array($data) || !isset($data['items']) || !is_array($data['items'])) {
            return ['items'=>[], '_error'=>'parse_failed', '_raw'=>$json];
        }
        return $data;
    }
}
