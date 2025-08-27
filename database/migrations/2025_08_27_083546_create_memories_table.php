<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('memories', function (Blueprint $t) {
            $t->id();

            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Namespace/ambito (es. "default", "whatsapp", "ordering", etc.)
            $t->string('namespace', 64)->default('default');

            // Contenuto (strutturato o testuale). JSON consigliato per RAG/agentica.
            $t->json('content');

            // Opzionale: scadenza della memoria
            $t->timestamp('expires_at')->nullable();

            $t->timestamps();

            $t->unique(['user_id', 'namespace']); // 1 contesto per namespace/utente
        });
    }

    public function down(): void {
        Schema::dropIfExists('memories');
    }
};
