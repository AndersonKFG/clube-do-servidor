<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoricoPlanilha extends Model
{
    protected $table = 'historico_planilhas';
    protected $fillable = [
        'nome_arquivo',
        'tamanho_bytes',
        'qtd_linhas',
        'user_id',
        'data_envio',
        'mudancas_json'
    ];
    public $timestamps = false;
    protected $casts = [
        'data_envio' => 'datetime',
        'mudancas_json' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
