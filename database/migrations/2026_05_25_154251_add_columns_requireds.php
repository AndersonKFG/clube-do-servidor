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
        // Verifica se a coluna deleted_at JÁ EXISTE antes de tentar criar
        if (!Schema::hasColumn('empresas', 'deleted_at')) {
            Schema::table('empresas', function (Blueprint $table) {
                $table->dateTime('deleted_at')->nullable();
            });
        }
        
        // Faz a mesma verificação de segurança para a tabela users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'registration_number')) {
                $table->string('registration_number')->nullable();
            }
            if (!Schema::hasColumn('users', 'contract_type')) {
                $table->string('contract_type')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['registration_number', 'contract_type']);
        });
    }
};
