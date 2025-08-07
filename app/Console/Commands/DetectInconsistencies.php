<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RegistroAtendimentoApi; // Importe o modelo dos dados da API
use App\Models\Inconsistencia;       // Importe o modelo de Inconsistencia
use Carbon\Carbon;

class DetectInconsistencies extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:detect-inconsistencies {--limit= : Limite de registros a processar} {--offset= : Offset para iniciar a leitura}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Detecta inconsistências nos dados de atendimento da API e as registra.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando detecção de inconsistências nos registros de atendimento...');

        $query = RegistroAtendimentoApi::query();

        // Aplicar limite e offset se fornecidos
        if ($this->option('limit')) {
            $query->limit($this->option('limit'));
        }
        if ($this->option('offset')) {
            $query->offset($this->option('offset'));
        }

        $registros = $query->get(); // Pega todos os registros ou os registros do limite/offset

        if ($registros->isEmpty()) {
            $this->info('Nenhum registro de atendimento encontrado para analisar.');
            return Command::SUCCESS;
        }

        $detectedInconsistenciesCount = 0;
        $processedRecordsCount = 0;

        foreach ($registros as $registro) {
            $processedRecordsCount++;
            $inconsistencias = $this->runInconsistencyChecks($registro);

            // Deleta inconsistências antigas para este registro e insere as novas
            Inconsistencia::where('registro_atendimento_api_id', $registro->id)->delete();

            foreach ($inconsistencias as $inconsistenciaData) {
                $inconsistenciaData['registro_atendimento_api_id'] = $registro->id;
                Inconsistencia::create($inconsistenciaData);
                $detectedInconsistenciesCount++;
            }

            $this->info("Analisado registro #{$registro->id} (CO: {$registro->co_atendimento}). Inconsistências: " . count($inconsistencias));
        }

        $this->info("Detecção concluída. Total de registros analisados: {$processedRecordsCount}. Total de inconsistências registradas: {$detectedInconsistenciesCount}.");

        return Command::SUCCESS;
    }

    /**
     * Roda todas as verificações de inconsistência para um único registro.
     * @param RegistroAtendimentoApi $registro
     * @return array Um array de arrays, onde cada sub-array é uma inconsistência detectada.
     */
    protected function runInconsistencyChecks(RegistroAtendimentoApi $registro): array
    {
        $inconsistencias = [];

        // --- Regras de Inconsistência ---

        // 1. Campos Obrigatórios Vazios
        $inconsistencias = array_merge($inconsistencias, $this->checkRequiredFields($registro));

        // 2. Inconsistência Lógica: Uso de Drogas vs. Relações Sexuais sob Drogas 
        if (
            $registro->uso_droga === 'Não' &&
            $registro->st_relacao_sexual === 'Sim' &&
            is_array($registro->tipo_relacao_sexual) &&
            in_array('Vaginal Insertivo (penetrar vagina)', $registro->tipo_relacao_sexual) && // Exemplo: se incluir esse tipo e for sob drogas.
            // Para verificar "sob uso de drogas", precisaríamos de um campo mais específico
            // ou uma regra mais complexa se 'tipo_relacao_sexual' contém essa informação.
            // Vou criar uma suposição aqui: se o campo 'ds_orientacao_sexual' ou similar implica uso de drogas durante sexo.
            // Baseado na API: "costuma estabelecer relações sexuais sob o uso de drogas?" (campo ainda não mapeado na sua tabela)
            // Assumindo que este campo está em `ds_orientacao_sexual` ou você o adicionará:
            // Por enquanto, usarei uma suposição ou o campo mais próximo
            // Exemplo baseado na descrição: se uso_droga é 'Não' mas algo relacionado a drogas e sexo aparece.
            // No seu POP: "costuma estabelecer relações sexuais sob o uso de drogas?"
            // Assumindo que essa resposta é um campo booleano 'st_relacao_sexual_uso_droga'
            // ou a "tipo_relacao_sexual" pode ter uma opção 'sob uso de drogas'
            // Se `tipo_relacao_sexual` é um System.Object[], o que indica pode conter mais de uma coisa,
            // e se 'sexo_dinheiro' ou 'trabalhador_sexo' forem 'Sim', pode haver inconsistência.

            // REGRA: Paciente não usa drogas, mas tem relações sexuais e uma delas é "sob uso de drogas"
            // (Assumindo que 'tipo_relacao_sexual' pode ter um item como 'Sob uso de drogas')
            is_array($registro->tipo_relacao_sexual) &&
            in_array('Relação sexual sob uso de drogas', $registro->tipo_relacao_sexual) // Supondo este valor
        ) {
            $inconsistencias[] = $this->createInconsistencia(
                $registro->id,
                'DADO_CONTRADITORIO',
                'uso_droga, tipo_relacao_sexual',
                'uso_droga: ' . ($registro->uso_droga ?? 'Vazio') . ', tipo_relacao_sexual: ' . implode('|', $registro->tipo_relacao_sexual ?? []),
                'uso_droga: Sim OU tipo_relacao_sexual não deve incluir "Relação sexual sob uso de drogas"',
                'Paciente negou uso de drogas, mas relatou ter relações sexuais sob efeito de drogas.'
            );
        }

        // 3. Data de Nascimento e Idade Incoerente 
        if ($registro->dt_nascimento) {
            $idade = Carbon::parse($registro->dt_nascimento)->age;
            // Exemplo de regra: escolaridade de 12+ anos para alguém com menos de 15 anos é inconsistente
            if ($idade < 15 && $registro->escolaridade === 'De 12 e mais anos') {
                $inconsistencias[] = $this->createInconsistencia(
                    $registro->id,
                    'DADO_CONTRADITORIO',
                    'dt_nascimento, escolaridade',
                    "Idade: {$idade}, Escolaridade: {$registro->escolaridade}",
                    'Idade e escolaridade inconsistentes.',
                    'Idade aparente do paciente não condiz com seu nível de escolaridade.'
                );
            }
            // Exemplo de regra: "Já teve relação sexual?" for "Sim" para uma idade muito baixa (ex: < 12 anos)
            if ($idade < 12 && $registro->st_relacao_sexual === 'Sim') {
                $inconsistencias[] = $this->createInconsistencia(
                    $registro->id,
                    'DADO_CONTRADITORIO',
                    'dt_nascimento, st_relacao_sexual',
                    "Idade: {$idade}, Já teve relação sexual: {$registro->st_relacao_sexual}",
                    'Idade precoce para relação sexual.',
                    'Idade do paciente é muito baixa para ter tido relação sexual.'
                );
            }
        }


        // 4. Autorização para Contato (se HIV+) 
        // Esta regra exige que você saiba se o paciente é HIV+.
        // Assumindo que tp_hiv_complementar_laboratorial = 'Reagente' ou similar
        if (($registro->tp_hiv_complementar_laboratorial === 'Reagente' || $registro->tp_resultado_hiv === 'Reagente') && $registro->st_autoriza_contato === 'Não') {
            $inconsistencias[] = $this->createInconsistencia(
                $registro->id,
                'DADO_CONTRADITORIO',
                'st_autoriza_contato',
                "Status HIV: Reagente, Autoriza Contato: {$registro->st_autoriza_contato}",
                'Autorização para contato deve ser "Sim" se HIV+.',
                'Paciente HIV+ não autorizou contato, o que é obrigatório para acompanhamento.'
            );
        }

        // 5. Identidade de Gênero: não pode ser "não informado" 
        if ($registro->genero === 'Não informado' || $registro->genero === '' || $registro->genero === null) {
            $inconsistencias[] = $this->createInconsistencia(
                $registro->id,
                'DADO_INCOMPLETO',
                'genero',
                $registro->genero ?? 'Vazio',
                'Campo "Gênero" não pode ser "Não informado" ou vazio.',
                'Identidade de Gênero do paciente não informada ou inválida.'
            );
        }


        // 6. Histórico Sexual Condicional: "Tipo de parceria sexual" e "gestante?" só se "Já teve relação sexual" for "Sim" 
        if ($registro->st_relacao_sexual === 'Não') {
            if (is_array($registro->parceria_sexual) && !empty($registro->parceria_sexual)) {
                $inconsistencias[] = $this->createInconsistencia(
                    $registro->id,
                    'DADO_CONTRADITORIO',
                    'st_relacao_sexual, parceria_sexual',
                    "Já teve relação sexual: {$registro->st_relacao_sexual}, Parceria Sexual: " . implode('|', $registro->parceria_sexual ?? []),
                    'Parceria sexual informada, mas "Já teve relação sexual" é "Não".',
                    'Histórico sexual inconsistente: parceria sexual preenchida sem ter tido relação sexual.'
                );
            }
            if ($registro->st_gestante === 'Sim') { // Se mulher, obviamente
                $inconsistencias[] = $this->createInconsistencia(
                    $registro->id,
                    'DADO_CONTRADITORIO',
                    'st_relacao_sexual, st_gestante',
                    "Já teve relação sexual: {$registro->st_relacao_sexual}, Gestante: {$registro->st_gestante}",
                    'Gestante informada, mas "Já teve relação sexual" é "Não".',
                    'Inconsistência de gestação: paciente gestante sem histórico de relação sexual.'
                );
            }
        }
        // ... Você adicionará mais regras aqui, baseadas no POP ...
        // Ex: Drogas/Instrumentos, Álcool/Drogas interfere, ISTs, etc.

        // Exemplo de como você pode adicionar outras verificações baseadas no POP:
        // Ex: `st_situacao_rua`, `st_liberdade` e `cpf` 
        if (($registro->st_situacao_rua === 'Sim' || $registro->st_liberdade === 'Sim') && !empty($registro->cpf)) {
            // Isso seria uma inconsistência se o CPF deve ser NULO para esses casos
            // O POP diz "exceto para pessoa em situação de rua, privada de liberdade e estrangeiro não residente)."
            // O que implica que se ela ESTÁ nessas situações, o CPF DEVE ser nulo.
            // Portanto, se tiver CPF e estiver nessas situações, é inconsistência.
            $inconsistencias[] = $this->createInconsistencia(
                $registro->id,
                'DADO_CONTRADITORIO',
                'cpf, st_situacao_rua, st_liberdade',
                "CPF: {$registro->cpf}, Situação de Rua: {$registro->st_situacao_rua}, Privada Liberdade: {$registro->st_liberdade}",
                'CPF deve ser nulo para pessoa em situação de rua/privada de liberdade.',
                'CPF preenchido para paciente em situação de rua ou privada de liberdade.'
            );
        }

        return $inconsistencias;
    }

    /**
     * Verifica campos obrigatórios e retorna inconsistências.
     * @param RegistroAtendimentoApi $registro
     * @return array
     */
    protected function checkRequiredFields(RegistroAtendimentoApi $registro): array
    {
        $inconsistencias = [];
        $requiredFields = [
            'unidade',
            'dt_atendimento',
            'no_profissional_atendimento',
            'st_primeiro_atendimento',
            'no_civil',
            'dt_nascimento',
            'pais_nacionalidade',
            'raca',
            'escolaridade',
            'genero',
            'orgao_genital',
            'ds_orientacao_sexual',
            'motivos_procura', // Campo que deve ser array/json
            'st_situacao_rua',
            'st_liberdade',
            'st_relacao_sexual',
            'st_gestante',
            'sexo_dinheiro',
            'trabalhador_sexo',
            'uso_droga',
            'st_instrumento',
            'st_dose_alcool',
            'st_uso_anabolizante',
            'st_uso_hormonio',
            'st_uso_silicone',
            'st_sintoma_ist',
            'st_diagnostico_ist',
            'st_vacina_hepatite',
            'st_teste_hiv',
            'tp_hepatite_b_teste_rapido_hbsag',
            'tp_hepatite_c_teste_rapido',
            'tp_sifilis_teste_rapido',
            'populacao_chave'
        ];

        // Campos com exceção para vazio, que devem ser nulos
        $nullableExceptions = [
            'no_social', // POP: pode ser nulo 
            // 'no_mae' (POP: pode ocorrer de não ter, mas idealmente deve ser justificado, o que não temos campo ainda)
            // 'cpf' (POP: exceto para rua, liberdade, estrangeiro) 
            // 'uf_residencia' (POP: exceto para estrangeiro) 
        ];

        foreach ($requiredFields as $field) {
            $value = $registro->{$field};

            $isInvalid = false;
            $currentValue = '';

            if (is_null($value) || $value === '' || (is_string($value) && trim($value) === '')) {
                // É considerado vazio ou nulo
                $isInvalid = true;
                $currentValue = 'Vazio/Nulo';
            } elseif (is_array($value)) {
                // Para campos que deveriam ser arrays/JSON
                if (empty($value) && !in_array($field, $nullableExceptions)) {
                    $isInvalid = true;
                    $currentValue = 'Array Vazio';
                }
                $currentValue = json_encode($value); // Para logs/visualização
            }

            // Exceções para campos que podem ser nulos sem ser inconsistência
            if (in_array($field, $nullableExceptions) && ($value === null || $value === '')) {
                $isInvalid = false; // Não é inconsistência se é uma exceção e está nulo/vazio
            }

            // Tratamento específico para CPF se for caso de exceção de não preenchimento 
            if ($field === 'cpf') {
                if (($registro->st_situacao_rua === 'Sim' || $registro->st_liberdade === 'Sim') && empty($value)) {
                    $isInvalid = false; // Não é inconsistência, pois é uma exceção e está vazio
                } elseif (!empty($value) && ($registro->st_situacao_rua === 'Não' && $registro->st_liberdade === 'Não') && !$this->isValidCpf($value)) {
                    // Se não é exceção e tem CPF, verificar se é válido. (Adicione função isValidCpf)
                    $isInvalid = true;
                    $currentValue = $value;
                    $description = "CPF inválido ou formatado incorretamente.";
                }
            }


            if ($isInvalid) {
                $inconsistencias[] = $this->createInconsistencia(
                    $registro->id,
                    'DADO_EM_BRANCO',
                    $field,
                    $currentValue,
                    'Campo obrigatório não preenchido ou vazio.',
                    "Campo '{$field}' está em branco ou vazio. "
                );
            }
        }
        return $inconsistencias;
    }

    /**
     * Helper para criar um array de dados de inconsistência.
     */
    protected function createInconsistencia(
        int $registroAtendimentoApiId,
        string $tipo,
        string $campoAfetado,
        string $valorAtual,
        string $valorEsperado,
        string $descricao
    ): array {
        // A URL de correção pode ser dinâmica. Exemplo:
        $baseUrlCorrecao = "https://sistemaexterno.com.br/paciente/";
        $urlCorrecao = $baseUrlCorrecao . ($registroAtendimentoApiId ?? 'unknown') . '/editar'; // Usar o ID do registro

        return [
            'registro_atendimento_api_id' => $registroAtendimentoApiId,
            'tipo_inconsistencia' => $tipo,
            'campo_afetado' => $campoAfetado,
            'valor_atual' => $valorAtual,
            'valor_esperado' => $valorEsperado,
            'descricao' => $descricao,
            'url_correcao' => $urlCorrecao,
            'status' => 'pendente',
            'detectada_em' => Carbon::now(),
        ];
    }

    /**
     * Adicione uma função auxiliar para validar CPF se necessário.
     * Exemplo BÁSICO, não para validação rigorosa de CPF real.
     * Para validação completa, use uma biblioteca ou função mais robusta.
     */
    protected function isValidCpf(string $cpf): bool
    {
        // Remove caracteres não numéricos
        $cpf = preg_replace('/[^0-9]/', '', $cpf);

        // Verifica se tem 11 dígitos
        if (strlen($cpf) !== 11) {
            return false;
        }

        // Verifica se todos os dígitos são iguais (ex: "111.111.111-11")
        if (preg_match('/(\d)\1{10}/', $cpf)) {
            return false;
        }

        // Validação dos dígitos verificadores
        for ($t = 9; $t < 11; $t++) {
            for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += $cpf[$c] * (($t + 1) - $c);
            }
            $d = ((10 * $d) % 11) % 10;
            if ($cpf[$c] != $d) {
                return false;
            }
        }
        return true;
    }
}