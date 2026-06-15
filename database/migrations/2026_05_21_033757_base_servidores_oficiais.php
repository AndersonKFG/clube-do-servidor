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
        Schema::create('base_servidores_oficiais', function (Blueprint $table) {
            $table->id();
            $table->string('cpf', 11)->unique()->index();
            $table->string('matricula', 50);
            $table->string('secretaria', 150);
            $table->string('vinculo', 100);
            $table->timestamp('atualizado_em')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('base_servidores_oficiais');
    }
};