<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('sku')->nullable();
            $t->string('unit', 16)->nullable();      // es. kg, pezzi, cassa, L
            $t->decimal('price', 10, 2)->nullable(); // opzionale
            // Elenco aziende che vendono il prodotto (array di ID company)
            $t->json('companies')->nullable()->comment('Array di company_id che vendono il prodotto');
            $t->timestamps();

            $t->unique(['name']); // opzionale ma utile
        });
    }
    public function down(): void {
        Schema::dropIfExists('products');
    }
};
