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
        Schema::table('empresas', function (Blueprint $table) {
            $table->dropForeign(['aprovada_por_id']);
            
            if (Schema::hasColumn('empresas', 'data_fim_convenio')) {
                $table->dropColumn('data_fim_convenio');
            }
            if (Schema::hasColumn('empresas', 'data_aprovada')) {
                $table->dropColumn('data_aprovada');
            }
            if (Schema::hasColumn('empresas', 'aprovada_por_id')) {
                $table->dropColumn('aprovada_por_id');
            }
            if (Schema::hasColumn('empresas', 'empresa_deleted_at')) {
                $table->dropColumn('empresa_deleted_at');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('registration_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('empresas', function (Blueprint $table) {
            $table->date('data_fim_convenio')->nullable();
            $table->timestamp('data_aprovada')->nullable();
            $table->unsignedBigInteger('aprovada_por_id')->nullable();
            $table->timestamp('empresa_deleted_at')->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('registration_number', 50)->nullable();
        });
    }
};
