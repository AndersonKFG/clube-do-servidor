<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BaseServidoresOficial extends Model
{
    use HasFactory;

    protected $table = 'base_servidores_oficiais';

    public $timestamps = false;

    protected $fillable = [
        'cpf',
        'matricula',
        'secretaria',
        'vinculo',
    ];
}