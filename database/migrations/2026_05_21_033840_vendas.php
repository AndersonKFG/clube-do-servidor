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
        Schema::create('vendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servidor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('empresa_id')->constrained('empresas')->onDelete('cascade');
            $table->decimal('valor_total', 10, 2);
            $table->decimal('valor_pago', 10, 2);
            $table->text('descricao')->nullable();
            $table->string('status', 20)->default('pendente');
            $table->uuid('token_validacao')->unique();
            $table->timestamp('data_registro')->useCurrent();
            $table->dateTime('data_validacao')->nullable();
            $table->foreignId('validado_por_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendas');
    }
};