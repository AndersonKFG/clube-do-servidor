<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('base_servidores_oficiais', function (Blueprint $table) {
            $table->string('secretaria_sigla', 20)->nullable()->after('secretaria');
            $table->date('cadastro_em')->nullable();
            $table->date('saida_em')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('base_servidores_oficiais', function (Blueprint $table) {
            $table->dropColumn(['secretaria_sigla', 'cadastro_em', 'saida_em']);
        });
    }
};
