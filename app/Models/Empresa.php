<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Empresa extends Model
{
    use HasFactory, SoftDeletes;

    // Desativa os campos criados automaticamente timestamps (created_at/updated_at), 
    // já que usamos apenas o data_cadastro estático controlado via migration.
    public $timestamps = false;

    protected $fillable = [
        'cnpj',
        'nome_empresa',
        'razao_social',
        'proprietario_id',
        'descricao_empresa',
        'data_cadastro',
        'ativa',
        'data_fim_convenio',
        'produtos_com_desconto',
        'percentual_desconto_maximo',
        'categoria',
        'link_redes_sociais',
        'logo',
        'banner',
        'data_aprovada',
        'aprovada_por_id',
        'localizacao',
    ];

    protected $casts = [
        'data_cadastro' => 'datetime',
        'ativa' => 'boolean',
        'data_fim_convenio' => 'date',
        'percentual_desconto_maximo' => 'integer',
        'data_aprovada' => 'datetime',
    ];

    /**
     * Relacionamento BelongsTo: Dono da empresa.
     */
    public function proprietario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proprietario_id');
    }

    /**
     * Relacionamento BelongsTo: Gestor da prefeitura que aprovou o convênio.
     */
    public function aprovadaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'aprovada_por_id');
    }

    /**
     * Relacionamento One-to-Many: Histórico de vendas recebidas pela empresa.
     */
    public function vendasRecebidas(): HasMany
    {
        return $this->hasMany(Venda::class, 'empresa_id');
    }

    /**
     * Relacionamento Many-to-Many inverso: Funcionários associados ao caixa.
     */
    public function funcionariosCaixa(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'empresa_user');
    }
}