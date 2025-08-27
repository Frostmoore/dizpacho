<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();

            $t->foreignId('order_id')->constrained('orders')->cascadeOnDelete();

            // Nome del prodotto come capito/normalizzato
            $t->string('name');

            // Link opzionale al prodotto di catalogo
            $t->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();

            // Quantità + unità
            $t->decimal('quantity', 10, 3)->default(1);
            $t->string('unit', 16)->nullable();

            // Note (es. "mature", "piccole", ecc.)
            $t->text('notes')->nullable();

            $t->timestamps();

            $t->index(['order_id', 'product_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('order_items');
    }
};
