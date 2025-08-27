<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('messages', function (Blueprint $t) {
            $t->id();

            // Ogni messaggio è associato a un user (qualsiasi ruolo). 
            // Se prevedi messaggi anche da esterni "non registrati", crea user "customer" al volo.
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $t->enum('direction', ['in','out']);  // in=ricevuto, out=inviato
            $t->string('channel', 32)->default('whatsapp'); // whatsapp, sms, email, ecc.

            // ID del provider (es. MessageSid Twilio) per idempotenza/tracking
            $t->string('provider_message_id')->nullable();

            // Mittente/destinatario (es. "whatsapp:+39...")
            $t->string('from')->nullable();
            $t->string('to')->nullable();

            // Testo e payload grezzo (es. POST Twilio)
            $t->longText('body')->nullable();
            $t->json('payload')->nullable();

            // Stato (received|queued|sent|delivered|read|failed|...)
            $t->string('status', 32)->nullable();

            $t->timestamps();

            $t->index(['user_id', 'direction', 'channel']);
            $t->unique(['channel', 'provider_message_id']); // evita duplicati del provider
        });
    }

    public function down(): void {
        Schema::dropIfExists('messages');
    }
};
