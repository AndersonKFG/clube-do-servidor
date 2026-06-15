<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MapeamentoSecretaria extends Model
{
    protected $table = 'mapeamento_secretarias';
    protected $fillable = ['nome_planilha', 'nome_oficial', 'sigla'];
}
