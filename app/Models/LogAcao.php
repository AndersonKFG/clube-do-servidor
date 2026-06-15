<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LogAcao extends Model
{
    use HasFactory;

    protected $table = 'logs_acoes';

    protected $fillable = [
        'user_id',
        'acao',
        'descricao',
        'ip_address'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function registrar($acao, $descricao = null)
    {
        try {
            self::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'acao' => $acao,
                'descricao' => $descricao,
                'ip_address' => request()->ip()
            ]);
        } catch (\Exception $e) {
            // Ignorar erros de log para não quebrar a aplicação
        }
    }
}
