<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Venda extends Model
{
    use HasFactory;

    // Controlamos de forma manual os timestamps mapeados via migration
    public $timestamps = false;

    protected $fillable = [
        'servidor_id',
        'empresa_id',
        'valor_total',
        'valor_pago',
        'descricao',
        'status',
        'token_validacao',
        'data_registro',
        'data_validacao',
        'validado_por_id',
    ];

    protected $casts = [
        'valor_total' => 'decimal:2',
        'valor_pago' => 'decimal:2',
        'token_validacao' => 'string',
        'data_registro' => 'datetime',
        'data_validacao' => 'datetime',
    ];

    /**
     * Relacionamento BelongsTo: Servidor comprador.
     */
    public function servidor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'servidor_id');
    }

    /**
     * Relacionamento BelongsTo: Loja conveniada.
     */
    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'empresa_id');
    }

    /**
     * Relacionamento BelongsTo: Caixa autenticado que validou o token.
     */
    public function validadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validado_por_id');
    }

    /**
     * Acessor de Atributo Dinâmico: Substitui o @property valor_economizado.
     * Retorna a subtração em tempo real do valor original pelo pago com desconto.
     */
    protected function valorEconomizado(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->valor_total - $this->valor_pago,
        );
    }
}