<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            // Ruolo: superadmin | admin | operator | customer
            $t->enum('role', ['superadmin','admin','operator','customer'])
              ->default('customer')
              ->after('password');

            // Company (obbligatoria solo per operator -> vincolo applicativo)
            $t->foreignId('company_id')
              ->nullable()
              ->after('role')
              ->constrained('companies')
              ->nullOnDelete();

            // Facoltativo: se vuoi forzare a livello DB (MySQL 8+) che operator abbia company_id
            // $t->check("NOT (role = 'operator' AND company_id IS NULL)");
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('company_id');
            $t->dropColumn('company_id');
            $t->dropColumn('role');
        });
    }
};
