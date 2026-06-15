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
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('cnpj', 14)->unique();
            $table->string('nome_empresa', 100);
            $table->string('razao_social', 100);
            
            // fk_id_proprietario vinculando restritivamente
            $table->foreignId('proprietario_id')
                  ->constrained('users')
                  ->onDelete('restrict');
                  
            $table->text('descricao_empresa')->nullable();
            $table->timestamp('data_cadastro')->useCurrent(); // auto_now_add=True
            $table->boolean('ativa')->default(false);
            $table->date('data_fim_convenio')->nullable();
            $table->text('produtos_com_desconto')->nullable();
            $table->smallInteger('percentual_desconto_maximo')->nullable(); // tinyint/smallint nativo
            $table->string('categoria', 20)->default('servicos');
            $table->string('link_redes_sociais')->nullable();
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();
            $table->dateTime('data_aprovada')->nullable();
            
            // fk_aprovada_por nulo sob exclusão do gestor
            $table->foreignId('aprovada_por_id')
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
        Schema::dropIfExists('empresas');
    }
};