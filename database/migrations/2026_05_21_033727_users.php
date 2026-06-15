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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('cpf', 11)->unique();
            $table->string('complete_name', 255);
            $table->string('email')->unique()->nullable(); // Mantido do padrão Laravel/AbstractUser
            $table->string('password'); // Mantido do padrão Laravel/AbstractUser
            $table->string('phone', 11)->nullable();
            $table->string('selfie')->nullable();
            $table->string('contract_type', 20);
            $table->string('carteirinha_digital')->nullable();
            $table->string('carteirinha_preview')->nullable();
            $table->uuid('carteirinha_uuid')->nullable();
            $table->string('card_number', 8)->unique()->nullable();
            $table->integer('enrollment')->nullable();
            $table->dateTime('termo_acceptance_date')->nullable();
            $table->string('agency', 255)->nullable();
            $table->boolean('pode_emitir_carteirinha')->default(true);
            $table->boolean('carteirinha_bloqueada')->default(false);
            $table->boolean('is_manager')->default(false);
            $table->rememberToken(); // Mantido do padrão Laravel/AbstractUser
            $table->timestamps(); // Cria 'created_at' (date_joined) e 'updated_at'
            $table->softDeletes(); // Cria 'deleted_at'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};