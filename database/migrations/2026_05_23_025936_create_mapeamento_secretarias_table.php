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
        Schema::create('mapeamento_secretarias', function (Blueprint $table) {
            $table->id();
            $table->string('nome_planilha', 150)->unique();
            $table->string('nome_oficial', 150);
            $table->string('sigla', 20);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mapeamento_secretarias');
    }
};
