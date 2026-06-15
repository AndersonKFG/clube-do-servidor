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
            $table->dateTime('cadastro_em')->nullable()->change();
            $table->dateTime('saida_em')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('base_servidores_oficiais', function (Blueprint $table) {
            $table->date('cadastro_em')->nullable()->change();
            $table->date('saida_em')->nullable()->change();
        });
    }
};
