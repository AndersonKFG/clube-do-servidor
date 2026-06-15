<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MapeamentoVinculo extends Model
{
    protected $table = 'mapeamento_vinculos';
    protected $fillable = ['nome_planilha', 'nome_oficial'];
}
