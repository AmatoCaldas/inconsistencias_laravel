<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model para registros de atendimento da API do Ministério da Saúde
 * 
 * Este modelo representa os dados completos de um atendimento obtidos
 * através da API do CTA (Centro de Testagem e Aconselhamento) do
 * Ministério da Saúde. Cada registro contém informações demográficas,
 * clínicas e de atendimento dos pacientes.
 * 
 * Relacionamentos:
 * - Possui muitas Inconsistências (one-to-many)
 * 
 * Campos JSON:
 * - motivos_procura: Array com motivos da procura pelo serviço
 * - parceria_sexual: Array com tipos de parceria sexual
 * - tipo_relacao_sexual: Array com tipos de relação sexual
 * - tipo_exposicao_risco: Array com tipos de exposição ao risco
 * - tipo_substancias: Array com substâncias utilizadas
 * - tipo_instrumento: Array com instrumentos utilizados
 * - sintoma_ist: Array com sintomas de IST
 * - diagnostico_ist: Array com diagnósticos de IST
 * - tratamento_tipo_ist: Array com tipos de tratamento
 * - seguimentos: Array com informações de seguimento
 * 
 * @author Sistema de Inconsistências
 * @version 1.0
 * @since 2025-08-06
 */
class RegistroAtendimentoApi extends Model
{
    use HasFactory;

    /**
     * Nome da tabela no banco de dados
     * 
     * @var string
     */
    protected $table = 'registro_atendimento_apis';

    /**
     * Campos que podem ser preenchidos em massa (mass assignment)
     * 
     * Inclui todos os campos relevantes recebidos da API do Ministério.
     * Os campos seguem a nomenclatura oficial da API para manter
     * compatibilidade e facilitar futuras integrações.
     * 
     * @var array<string>
     */
    protected $fillable = [
        // === DADOS BÁSICOS DO ATENDIMENTO ===
        'co_atendimento',                    // Código único do atendimento na API
        'unidade',                          // Unidade de saúde responsável
        'dt_atendimento',                   // Data do atendimento
        'no_profissional_atendimento',      // Nome do profissional
        'st_primeiro_atendimento',          // Se é primeiro atendimento

        // === DADOS PESSOAIS DO PACIENTE ===
        'no_civil',                         // Nome civil
        'no_social',                        // Nome social (se aplicável)
        'no_mae',                           // Nome da mãe
        'dt_nascimento',                    // Data de nascimento
        'cpf',                              // CPF (campo sensível)
        'pais_nacionalidade',               // País de nacionalidade
        'uf_residencia',                    // UF de residência
        'st_autoriza_contato',              // Autorização para contato

        // === DADOS DEMOGRÁFICOS ===
        'raca',                             // Raça/cor declarada
        'escolaridade',                     // Nível de escolaridade
        'genero',                           // Identidade de gênero
        'orgao_genital',                    // Órgão genital
        'ds_orientacao_sexual',             // Orientação sexual

        // === MOTIVOS E SITUAÇÃO SOCIAL ===
        'motivos_procura',                  // JSON: Motivos da procura
        'st_situacao_rua',                  // Se está em situação de rua
        'st_liberdade',                     // Situação de liberdade
        'st_relacao_sexual',                // Se teve relação sexual
        'parceria_sexual',                  // JSON: Tipos de parceria
        'st_gestante',                      // Se está gestante
        'sexo_dinheiro',                    // Sexo em troca de dinheiro
        'trabalhador_sexo',                 // Se é trabalhador do sexo

        // === COMPORTAMENTO DE RISCO ===
        'tipo_relacao_sexual',              // JSON: Tipos de relação
        'tipo_exposicao_risco',             // JSON: Exposições ao risco
        'uso_droga',                        // Uso de drogas
        'tipo_substancias',                 // JSON: Substâncias utilizadas
        'st_instrumento',                   // Uso de instrumentos
        'tipo_instrumento',                 // JSON: Tipos de instrumento
        'st_dose_alcool',                   // Uso de álcool
        'st_uso_anabolizante',              // Uso de anabolizantes
        'st_uso_hormonio',                  // Uso de hormônios
        'st_uso_silicone',                  // Uso de silicone
        'st_interfere_impede',              // Se algo interfere/impede

        // === SINTOMAS E DIAGNÓSTICOS ===
        'st_sintoma_ist',                   // Presença de sintomas IST
        'sintoma_ist',                      // JSON: Sintomas específicos
        'st_diagnostico_ist',               // Diagnóstico de IST
        'diagnostico_ist',                  // JSON: Diagnósticos específicos
        'st_tratamento',                    // Em tratamento
        'tratamento_tipo_ist',              // JSON: Tipos de tratamento

        // === VACINAS E TESTES ===
        'st_vacina_hepatite',               // Vacina para hepatite
        'st_teste_hiv',                     // Realizou teste HIV

        // === RESULTADOS HIV ===
        'tp_resultado_hiv',                 // Resultado do teste HIV
        'st_tratamento_hiv',                // Em tratamento para HIV
        'tp_hiv_inicial_tr',                // Teste rápido inicial HIV
        'tp_hiv_inicial_fluido_oral',       // Teste fluido oral HIV
        'tp_hiv_complementar_teste_rapido', // Teste rápido complementar
        'tp_hiv_complementar_laboratorial', // Teste laboratorial complementar
        'dt_hiv_complementar_laboratorial', // Data do teste laboratorial
        'ds_hiv_complementar_laboratorial', // Descrição do teste laboratorial
        'st_exame_cd4_hiv',                 // Exame CD4
        'st_exame_cv_hiv',                  // Exame carga viral
        'st_encaminhado_hiv',               // Encaminhado para HIV
        'st_primeira_consulta_hiv',         // Primeira consulta HIV
        'st_inicio_tratamento_hiv',         // Início do tratamento HIV

        // === OUTROS TESTES ===
        'tp_hepatite_b_teste_rapido_hbsag', // Teste rápido Hepatite B
        'tp_hepatite_c_teste_rapido',       // Teste rápido Hepatite C
        'tp_sifilis_teste_rapido',          // Teste rápido Sífilis
        'tp_interpretacao_resultado',       // Interpretação dos resultados
        'tp_laboratorial_nao_treponemico',  // Teste laboratorial não treponêmico

        // === SEGUIMENTO E POPULAÇÃO ===
        'seguimentos',                      // JSON: Dados de seguimento
        'populacao_chave',                  // População-chave identificada

        // === CONTROLE INTERNO ===
        'api_last_updated_at'               // Última atualização na API
    ];

    /**
     * Casting automático de tipos para os campos
     * 
     * Define como o Eloquent deve tratar automaticamente os campos
     * ao recuperar do banco e ao salvar. Campos JSON são convertidos
     * automaticamente para arrays PHP.
     * 
     * @var array<string, string>
     */
    protected $casts = [
        // === CAMPOS JSON (ARRAYS) ===
        'motivos_procura' => 'array',
        'parceria_sexual' => 'array',
        'tipo_relacao_sexual' => 'array',
        'tipo_exposicao_risco' => 'array',
        'tipo_substancias' => 'array',
        'tipo_instrumento' => 'array',
        'sintoma_ist' => 'array',
        'diagnostico_ist' => 'array',
        'tratamento_tipo_ist' => 'array',
        'seguimentos' => 'array',

        // === CAMPOS DE DATA ===
        'dt_atendimento' => 'date',
        'dt_nascimento' => 'date',
        'dt_hiv_complementar_laboratorial' => 'date',
        'api_last_updated_at' => 'datetime',
    ];

    /**
     * Relacionamento: Registro possui muitas Inconsistências
     * 
     * Define o relacionamento one-to-many com Inconsistencia.
     * Um registro de atendimento pode ter múltiplas inconsistências
     * detectadas em diferentes campos ou validações.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function inconsistencias()
    {
        return $this->hasMany(Inconsistencia::class, 'registro_atendimento_api_id');
    }

    /**
     * Scope para filtrar por unidade de atendimento
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $unidade Nome da unidade
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorUnidade($query, string $unidade)
    {
        return $query->where('unidade', 'like', '%' . $unidade . '%');
    }

    /**
     * Scope para filtrar por período de atendimento
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $dataInicial Data inicial (YYYY-MM-DD)
     * @param string $dataFinal Data final (YYYY-MM-DD)
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorPeriodo($query, string $dataInicial, string $dataFinal)
    {
        return $query->whereBetween('dt_atendimento', [$dataInicial, $dataFinal]);
    }

    /**
     * Scope para filtrar registros com inconsistências
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeComInconsistencias($query)
    {
        return $query->whereHas('inconsistencias');
    }

    /**
     * Scope para filtrar registros sem inconsistências
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSemInconsistencias($query)
    {
        return $query->whereDoesntHave('inconsistencias');
    }

    /**
     * Accessor para obter nome completo (civil ou social)
     * 
     * Prioriza o nome social quando disponível, caso contrário
     * retorna o nome civil.
     * 
     * @return string Nome para exibição
     */
    public function getNomeCompletoAttribute(): string
    {
        return $this->no_social ?? $this->no_civil ?? 'Nome não informado';
    }

    /**
     * Accessor para idade calculada
     * 
     * @return int|null Idade em anos ou null se não houver data de nascimento
     */
    public function getIdadeAttribute(): ?int
    {
        if (!$this->dt_nascimento) {
            return null;
        }

        // Como dt_nascimento é cast para 'date', precisamos tratá-lo adequadamente
        $dataNascimento = $this->attributes['dt_nascimento']
            ? \Carbon\Carbon::parse($this->attributes['dt_nascimento'])
            : null;

        return $dataNascimento ? $dataNascimento->diffInYears(now()) : null;
    }

    /**
     * Verifica se o registro tem inconsistências pendentes
     * 
     * @return bool True se há inconsistências pendentes
     */
    public function hasInconsistenciasPendentes(): bool
    {
        return $this->inconsistencias()
            ->where('status', Inconsistencia::STATUS_PENDENTE)
            ->exists();
    }

    /**
     * Conta o número total de inconsistências
     * 
     * @return int Número de inconsistências
     */
    public function contarInconsistencias(): int
    {
        return $this->inconsistencias()->count();
    }

    /**
     * Obtém a última data de atualização na API
     * 
     * @return string Data formatada
     */
    public function getUltimaAtualizacaoFormatadaAttribute(): string
    {
        return $this->api_last_updated_at?->format('d/m/Y H:i:s') ?? 'Não informado';
    }

    /**
     * Retorna array com campos que são considerados sensíveis
     * 
     * Estes campos contêm informações pessoais e devem ser tratados
     * com cuidado especial em relatórios e logs.
     * 
     * @return array<string>
     */
    public static function getCamposSensiveis(): array
    {
        return [
            'no_civil',
            'no_social',
            'no_mae',
            'cpf',
            'dt_nascimento'
        ];
    }

    /**
     * Retorna array com campos que são armazenados como JSON
     * 
     * @return array<string>
     */
    public static function getCamposJson(): array
    {
        return [
            'motivos_procura',
            'parceria_sexual',
            'tipo_relacao_sexual',
            'tipo_exposicao_risco',
            'tipo_substancias',
            'tipo_instrumento',
            'sintoma_ist',
            'diagnostico_ist',
            'tratamento_tipo_ist',
            'seguimentos'
        ];
    }
}