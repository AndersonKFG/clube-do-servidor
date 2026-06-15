<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaseServidorOficial extends Model
{
    protected $table = 'base_servidores_oficiais';
    protected $fillable = [
        'cpf',
        'matricula',
        'secretaria',
        'secretaria_sigla',
        'vinculo',
        'cadastro_em',
        'saida_em'
    ];
    
    // Disable default timestamps, because we are using atualizado_em custom timestamp on the table schema?
    // Wait, the migration for base_servidores_oficiais created in a previous interaction uses:
    // $table->timestamp('atualizado_em')->useCurrent()->useCurrentOnUpdate();
    // And it has NO created_at or updated_at.
    public $timestamps = false;
    
    protected $casts = [
        'cadastro_em' => 'date',
        'saida_em' => 'date',
        'atualizado_em' => 'datetime'
    ];
}
