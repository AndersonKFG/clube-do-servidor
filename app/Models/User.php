<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use App\Notifications\CustomResetPasswordNotification;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    public const SECRETARIAS = [
        'SEDUC' => 'SEDUC - Secretaria de Educação e Esportes',
        'SMS' => 'SMS - Secretaria de Saúde',
        'SEMU' => 'SEMU - Secretaria da Mulher',
        'SAS' => 'SAS - Secretaria de Assistência Social e Combate à Fome',
        'SEDETEC' => 'SEDETEC - Secretaria de Desenvolvimento Econômico, Turismo, Tecnologia e Economia Criativa',
        'SDR' => 'SDR - Secretaria de Desenvolvimento Rural',
        'CEACA' => 'CEACA - Central de Abastecimento de Caruaru',
        'SM' => 'SM - Secretaria de Segurança Municipal de Caruaru',
        'SESP' => 'SESP - Secretaria de Serviços Públicos',
        'SIURB' => 'SIURB - Secretaria de Infraestrutura Urbana e Obras',
        'URB' => 'URB - Autarquia de Urbanização e Meio Ambiente de Caruaru',
        'AMC' => 'AMC - Autarquia de Mobilidade de Caruaru',
        'SSB' => 'SSB - Secretaria de Sustentabilidade e Bem-estar Animal',
        'FCC' => 'FCC - Fundação de Cultura de Caruaru',
        'SEGOV' => 'SEGOV - Secretaria de Governo e Relações Institucionais',
        'SEPLAG' => 'SEPLAG - Secretaria de Planejamento, Orçamento e Gestão',
        'SECAP' => 'SECAP - Secretaria de Captação de Recursos',
        'SEFAZ' => 'SEFAZ - Secretaria da Fazenda',
        'SEPE' => 'SEPE - Secretaria de Projetos Estratégicos',
        'CGM' => 'CGM - Controladoria-Geral do Município',
        'PGM' => 'PGM - Procuradoria-Geral do Município',
        'SAD' => 'SAD - Secretaria de Administração',
        'GP' => 'GP - Gabinete do Prefeito',
        'GVP' => 'GVP - Gabinete da Vice-Prefeita',
        'SECOM' => 'SECOM - Secretaria de Comunicação',
        'SAP' => 'SAP - Secretaria de Articulação Política',
        'CARUARUPREV' => 'CARUARUPREV - Instituto de Previdência dos Servidores Municipais de Caruaru',
    ];
    
    protected $fillable = [
        'cpf',
        'complete_name',
        'email',
        'password',
        'phone',
        'selfie',
        'contract_type',
        'carteirinha_digital',
        'carteirinha_preview',
        'carteirinha_uuid',
        'card_number',
        'enrollment',
        'termo_acceptance_date',
        'agency',
        'pode_emitir_carteirinha',
        'carteirinha_bloqueada',
    ];

    /**
     * Mutators para padronizar as entradas antes de ir pro banco
     */
    public function setCompleteNameAttribute($value)
    {
        $this->attributes['complete_name'] = mb_strtoupper($value, 'UTF-8');
    }

    public function setCpfAttribute($value)
    {
        $this->attributes['cpf'] = preg_replace('/\D/', '', $value);
    }

    public function setPhoneAttribute($value)
    {
        $this->attributes['phone'] = preg_replace('/\D/', '', $value);
    }

    /**
     * Atributos ocultados em serializações (JSON/Arrays).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Conversão de tipos nativos do banco de dados.
     */
    protected $casts = [
        'termo_acceptance_date' => 'datetime',
        'pode_emitir_carteirinha' => 'boolean',
        'carteirinha_bloqueada' => 'boolean',
        'is_manager' => 'boolean',
        'carteirinha_uuid' => 'string', // UUID tratado como string textual no PHP
    ];

    /**
     * Boot do modelo para escutar o evento de salvamento e disparar a lógica do card_number (Equivalente ao def save()).
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (!$user->card_number && $user->contract_type !== 'nao_servidor') {
                do {
                    $codigo = 'CSC' . strtoupper(Str::random(5));
                } while (static::where('card_number', $codigo)->exists());

                $user->card_number = $codigo;
            }
        });
    }

    /**
     * Relacionamento Many-to-Many: Empresas onde trabalha (Caixa).
     */
    public function empresasTrabalho(): BelongsToMany
    {
        return $this->belongsToMany(Empresa::class, 'empresa_user');
    }

    /**
     * Relacionamento One-to-Many: Empresas de propriedade deste usuário.
     */
    public function empresasDono(): HasMany
    {
        return $this->hasMany(Empresa::class, 'proprietario_id');
    }

    /**
     * Relacionamento One-to-Many: Compras realizadas pelo servidor.
     */
    public function comprasRealizadas(): HasMany
    {
        return $this->hasMany(Venda::class, 'servidor_id');
    }

    /**
     * Relacionamento One-to-Many: Vendas validadas por este usuário enquanto caixa.
     */
    public function vendasValidadasNoCaixa(): HasMany
    {
        return $this->hasMany(Venda::class, 'validado_por_id');
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPasswordNotification($token));
    }
}