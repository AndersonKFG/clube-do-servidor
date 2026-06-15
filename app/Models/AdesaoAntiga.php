<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdesaoAntiga extends Model
{
    use HasFactory;

    protected $table = 'adesoes_antigas';

    protected $fillable = [
        'cpf',
        'nome',
        'data_adesao',
    ];

    protected $casts = [
        'data_adesao' => 'datetime',
    ];
}
