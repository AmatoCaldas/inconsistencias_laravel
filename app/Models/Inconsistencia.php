<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model para gerenciamento de inconsistências de dados
 * 
 * Este modelo representa inconsistências detectadas nos dados de atendimento
 * da API do Ministério da Saúde. Cada inconsistência é vinculada a um registro
 * específico de atendimento e contém informações sobre o problema detectado.
 * 
 * Relacionamentos:
 * - Pertence a um RegistroAtendimentoApi (many-to-one)
 * 
 * @property int $id ID único da inconsistência
 * @property int $registro_atendimento_api_id ID do registro de atendimento relacionado
 * @property string $tipo_inconsistencia Categoria da inconsistência (ex: 'campo_obrigatorio', 'formato_invalido')
 * @property string $campo_afetado Nome do campo que apresenta inconsistência
 * @property string|null $valor_atual Valor atual (problemático) do campo
 * @property string|null $valor_esperado Valor esperado ou padrão correto
 * @property string $descricao Descrição detalhada da inconsistência
 * @property string|null $url_correcao URL para correção no sistema origem
 * @property string $status Status da inconsistência ('pendente', 'corrigida', 'ignorada')
 * @property \Illuminate\Support\Carbon $detectada_em Data/hora de detecção
 * @property \Illuminate\Support\Carbon|null $corrigida_em Data/hora de correção
 * 
 * @author Sistema de Inconsistências
 * @version 1.0
 * @since 2025-08-06
 */
class Inconsistencia extends Model
{
    use HasFactory;

    /**
     * Nome da tabela no banco de dados
     * 
     * @var string
     */
    protected $table = 'inconsistencias';

    /**
     * Campos que podem ser preenchidos em massa (mass assignment)
     * 
     * Esta propriedade define quais campos podem ser preenchidos
     * diretamente através de create() ou fill().
     * 
     * @var array<string>
     */
    protected $fillable = [
        'registro_atendimento_api_id',  // FK para o registro de atendimento
        'tipo_inconsistencia',          // Categoria da inconsistência
        'campo_afetado',               // Nome do campo problemático
        'valor_atual',                 // Valor encontrado (problemático)
        'valor_esperado',              // Valor que deveria estar presente
        'descricao',                   // Descrição detalhada do problema
        'url_correcao',                // URL para correção no sistema origem
        'status',                      // Status atual da inconsistência
        'detectada_em',                // Timestamp de detecção
        'corrigida_em'                 // Timestamp de correção (se aplicável)
    ];

    /**
     * Casting automático de tipos para os campos
     * 
     * O Eloquent automaticamente converte estes campos para os tipos especificados
     * ao recuperar do banco e ao salvar.
     * 
     * @var array<string, string>
     */
    protected $casts = [
        'detectada_em' => 'datetime',   // Converte para Carbon instance
        'corrigida_em' => 'datetime',   // Converte para Carbon instance
    ];

    /**
     * Relacionamento: Inconsistência pertence a um Registro de Atendimento
     * 
     * Define o relacionamento many-to-one com RegistroAtendimentoApi.
     * Uma inconsistência está sempre vinculada a um registro específico,
     * mas um registro pode ter múltiplas inconsistências.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function registroAtendimentoApi()
    {
        return $this->belongsTo(RegistroAtendimentoApi::class, 'registro_atendimento_api_id');
    }

    /**
     * Scope para filtrar inconsistências por status
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $status Status desejado ('pendente', 'corrigida', 'ignorada')
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeComStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope para filtrar inconsistências pendentes
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePendentes($query)
    {
        return $query->where('status', 'pendente');
    }

    /**
     * Scope para filtrar inconsistências por tipo
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $tipo Tipo da inconsistência
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorTipo($query, string $tipo)
    {
        return $query->where('tipo_inconsistencia', $tipo);
    }

    /**
     * Accessor para formatar a data de detecção
     * 
     * @return string Data formatada em português
     */
    public function getDetectadaEmFormatadaAttribute(): string
    {
        return $this->detectada_em->format('d/m/Y H:i:s');
    }

    /**
     * Verifica se a inconsistência foi corrigida
     * 
     * @return bool True se foi corrigida, false caso contrário
     */
    public function isCorrigida(): bool
    {
        return $this->status === 'corrigida' && !is_null($this->corrigida_em);
    }

    /**
     * Marca a inconsistência como corrigida
     * 
     * @return bool True se foi salva com sucesso
     */
    public function marcarComoCorrigida(): bool
    {
        $this->status = 'corrigida';
        $this->corrigida_em = now();

        return $this->save();
    }

    /**
     * Constantes para os tipos de inconsistência
     * 
     * Define os tipos padrão de inconsistências que o sistema pode detectar.
     */
    public const TIPO_CAMPO_OBRIGATORIO = 'campo_obrigatorio';
    public const TIPO_FORMATO_INVALIDO = 'formato_invalido';
    public const TIPO_VALOR_FORA_RANGE = 'valor_fora_range';
    public const TIPO_REFERENCIA_INVALIDA = 'referencia_invalida';
    public const TIPO_DUPLICATA = 'duplicata';

    /**
     * Constantes para os status da inconsistência
     */
    public const STATUS_PENDENTE = 'pendente';
    public const STATUS_CORRIGIDA = 'corrigida';
    public const STATUS_IGNORADA = 'ignorada';

    /**
     * Retorna array com todos os tipos disponíveis
     * 
     * @return array<string, string>
     */
    public static function getTiposDisponiveis(): array
    {
        return [
            self::TIPO_CAMPO_OBRIGATORIO => 'Campo obrigatório ausente',
            self::TIPO_FORMATO_INVALIDO => 'Formato inválido',
            self::TIPO_VALOR_FORA_RANGE => 'Valor fora do range esperado',
            self::TIPO_REFERENCIA_INVALIDA => 'Referência inválida',
            self::TIPO_DUPLICATA => 'Registro duplicado'
        ];
    }

    /**
     * Retorna array com todos os status disponíveis
     * 
     * @return array<string, string>
     */
    public static function getStatusDisponiveis(): array
    {
        return [
            self::STATUS_PENDENTE => 'Pendente',
            self::STATUS_CORRIGIDA => 'Corrigida',
            self::STATUS_IGNORADA => 'Ignorada'
        ];
    }
}