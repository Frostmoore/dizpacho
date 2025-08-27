<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();

            // Ogni ordine appartiene ad una company
            $t->foreignId('company_id')->constrained('companies')->cascadeOnDelete();

            // Dati cliente (es. da WhatsApp)
            $t->string('customer_phone')->index();
            $t->string('customer_name')->nullable();

            // Idempotenza su messaggi provenienti dal provider (Twilio, ecc.)
            $t->string('message_sid')->unique();

            // Testo grezzo e payload IA
            $t->text('raw_text');    // testo originale
            $t->json('ai_payload');  // JSON con items/delivery_date/note

            // Stato pipeline ordine
            $t->string('status')->default('received');

            $t->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('orders');
    }
};
