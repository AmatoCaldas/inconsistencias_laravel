<?php

namespace App\Services;

use DateTime;
use Exception;
use Illuminate\Support\Facades\Http; // Cliente HTTP do Laravel (baseado no Guzzle)
use Carbon\Carbon; // Biblioteca para manipulação de datas

/**
 * Serviço para integração com a API do Ministério da Saúde
 * 
 * Este serviço é responsável por:
 * - Conectar com a API externa do CTA (Centro de Testagem e Aconselhamento)
 * - Processar e normalizar os dados recebidos
 * - Converter formatos específicos da API para o padrão do sistema
 * 
 * @author Sistema de Inconsistências
 * @version 1.0
 * @since 2025-08-06
 */
class MinisterioApiService
{
    /**
     * Chave da API do Ministério da Saúde
     * 
     * IMPORTANTE: Por questões de segurança, a chave real foi removida.
     * Em produção, obtenha uma chave válida no portal oficial do Ministério.
     * 
     * @var string|null
     */
    private ?string $apiKey;

    /**
     * URL base da API do Ministério da Saúde (CTA)
     * 
     * @var string
     */
    private string $baseUrl = "https://cta.aids.gov.br/api/atendimento";

    /**
     * Construtor do serviço
     * 
     * Inicializa a chave da API a partir das variáveis de ambiente
     * e valida se está configurada corretamente.
     * 
     * @throws Exception Se a chave da API não estiver configurada
     */
    public function __construct()
    {
        $this->apiKey = env('MINISTERIO_API_KEY');

        // Validação da chave da API
        if (empty($this->apiKey)) {
            throw new \Exception(
                'MINISTERIO_API_KEY não configurada no arquivo .env. ' .
                'Por favor, configure sua chave da API do Ministério da Saúde.'
            );
        }
    }

    /**
     * Coleta e processa dados da API do Ministério para um período específico
     * 
     * Este método é o ponto de entrada principal para obter dados da API externa.
     * Ele faz a requisição, processa a resposta e retorna dados prontos para
     * serem salvos no banco de dados local.
     * 
     * @param string $dataInicial Data inicial no formato YYYY-MM-DD
     * @param string $dataFinal Data final no formato YYYY-MM-DD
     * @return array Array de registros processados e prontos para inserção no BD
     * @throws Exception Se houver erro na requisição ou processamento
     */
    public function fetchDataForPeriod(string $dataInicial, string $dataFinal): array
    {
        // Faz a requisição HTTP para a API externa
        $response = $this->fazerRequisicaoApi($dataInicial, $dataFinal);
        $processedRecords = [];

        // Analisa a resposta JSON e extrai os dados relevantes
        $apiData = $this->analisarRespostaJson($response);

        // Processa cada registro individual
        foreach ($apiData as $record) {
            // O Laravel Eloquent com $casts = ['json_field' => 'array']
            // automaticamente converte arrays para JSON ao salvar no BD
            $processedRecords[] = $this->processApiRecord($record);
        }

        return $processedRecords;
    }

    /**
     * Executa a requisição HTTP para a API externa
     * 
     * Utiliza o Laravel HTTP Client (Guzzle) para fazer a requisição
     * com os headers e parâmetros adequados.
     * 
     * @param string $dataInicial Data inicial para filtro
     * @param string $dataFinal Data final para filtro
     * @return string Corpo bruto da resposta HTTP
     * @throws Exception Se a requisição falhar ou retornar erro HTTP
     */
    private function fazerRequisicaoApi(string $dataInicial, string $dataFinal): string
    {
        // Constrói a URL com os parâmetros de data
        $url = $this->baseUrl . "?dt_inicial=" . $dataInicial . "&dt_final=" . $dataFinal;

        try {
            // Faz a requisição HTTP com os headers necessários
            $response = Http::withHeaders([
                'X-API-KEY' => $this->apiKey,
                'Accept' => 'application/json',
                'User-Agent' => 'Sistema-Inconsistencias/1.0'
            ])
                ->timeout(60) // Timeout de 60 segundos para APIs governamentais
                ->get($url);

            // Verifica se a requisição foi bem-sucedida
            if ($response->failed()) {
                $statusCode = $response->status();
                $body = $response->body();
                throw new Exception(
                    "Erro na requisição à API do Ministério. " .
                    "Status HTTP: {$statusCode}. Resposta: {$body}"
                );
            }

            return $response->body();

        } catch (\Exception $e) {
            throw new Exception(
                "Falha ao conectar com a API do Ministério da Saúde: " . $e->getMessage(),
                0,
                $e
            );
        }
    }

    /**
     * Analisa a resposta JSON da API e extrai o array de dados
     * 
     * A API do Ministério retorna um JSON com estrutura específica:
     * - "status": indicador de sucesso
     * - "data": array com os registros de atendimento
     * - "length": quantidade de registros
     * 
     * @param string $apiResponseString Resposta JSON completa da API
     * @return array Array de registros brutos extraídos
     * @throws Exception Se o JSON for inválido ou a estrutura inesperada
     */
    private function analisarRespostaJson(string $apiResponseString): array
    {
        // Verifica se a resposta não está vazia
        if (empty($apiResponseString)) {
            return [];
        }

        // Decodifica o JSON
        $responseData = json_decode($apiResponseString, true);

        // Verifica se houve erro na decodificação do JSON
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception(
                "Erro ao decodificar JSON da API: " . json_last_error_msg() .
                ". Resposta recebida: " . substr($apiResponseString, 0, 500) . "..."
            );
        }

        // Verifica a estrutura esperada da resposta
        if (
            isset($responseData['status']) &&
            $responseData['status'] === 'success' &&
            isset($responseData['data']) &&
            is_array($responseData['data'])
        ) {
            $processedRecords = [];

            // Processa cada item do array de dados
            foreach ($responseData['data'] as $item) {
                if (is_string($item)) {
                    // Se o item é uma string no formato customizado "@unidade=COA..."
                    $parsedItem = $this->parseCustomStringRecord($item);
                    if (!empty($parsedItem)) {
                        $processedRecords[] = $parsedItem;
                    }
                } elseif (is_array($item) && !empty($item)) {
                    // Se o item já é um array (JSON decodificado)
                    $processedRecords[] = $item;
                }
                // Ignora itens nulos ou vazios
            }

            return $processedRecords;
        }

        // Retorna array vazio se a estrutura for inválida
        return [];
    }

    /**
     * Converte string customizada da API em array associativo PHP
     * 
     * A API às vezes retorna dados em formato string customizado:
     * "@unidade=COA Curitiba; no_civil=João Silva; cpf=12345678901"
     * 
     * Este método converte esse formato para array PHP padrão.
     * 
     * @param string $recordString String no formato customizado da API
     * @return array Array associativo representando o registro
     */
    private function parseCustomStringRecord(string $recordString): array
    {
        // Remove caracteres de delimitação (@, {, })
        $recordString = trim($recordString, '{}@');

        // Separa os pares chave=valor por ponto e vírgula
        $pairs = explode(';', $recordString);
        $record = [];

        foreach ($pairs as $pair) {
            // Separa chave e valor pelo primeiro sinal de =
            $parts = explode('=', $pair, 2);

            if (count($parts) === 2) {
                $key = trim($parts[0]);
                $value = trim($parts[1]);

                // Conversões de tipo para melhor compatibilidade
                if (str_contains($value, 'System.Object[]')) {
                    // Arrays vazios vindos do .NET
                    $value = [];
                } elseif (strtolower($value) === 'true') {
                    $value = true;
                } elseif (strtolower($value) === 'false') {
                    $value = false;
                } elseif (is_numeric($value) && !str_contains($value, '-') && !str_contains($value, '/')) {
                    // Converte números (evita datas com - ou /)
                    $value = (int) $value;
                }

                $record[$key] = $value;
            }
        }

        return $record;
    }

    /**
     * Processa e normaliza um registro da API para o formato do sistema
     * 
     * Este método:
     * - Mapeia nomes de campos se necessário
     * - Valida e sanitiza dados
     * - Garante compatibilidade com o modelo de dados local
     * - Adiciona timestamps de controle
     * 
     * @param array $record Registro bruto da API
     * @return array Registro processado e pronto para salvar no BD
     */
    private function processApiRecord(array $record): array
    {
        // Mapeamento de campos da API para colunas do BD (se necessário)
        $fieldMapping = [
            // Exemplo: 'nome_api' => 'nome_bd',
            // Atualmente os nomes coincidem, mas pode ser necessário no futuro
        ];

        $processed = [];

        // Aplica mapeamento de campos
        foreach ($record as $apiFieldName => $value) {
            $dbColumnName = $fieldMapping[$apiFieldName] ?? $apiFieldName;
            $processed[$dbColumnName] = $value;
        }

        // Tratamento especial para campos JSON no banco de dados
        $jsonFields = $this->getJsonFields();

        foreach ($jsonFields as $field) {
            // Garante que campos JSON são arrays ou null
            if (isset($processed[$field]) && !is_array($processed[$field])) {
                // Converte para array vazio se não for array
                $processed[$field] = [];
            }
        }

        // Adiciona timestamp de controle da API
        $processed['api_last_updated_at'] = isset($record['dt_atendimento'])
            ? Carbon::parse($record['dt_atendimento'])->toDateTimeString()
            : Carbon::now()->toDateTimeString();

        return $processed;
    }

    /**
     * Retorna lista de campos que são armazenados como JSON no banco
     * 
     * Estes campos podem conter arrays ou objetos complexos e são
     * automaticamente convertidos pelo Eloquent usando $casts.
     * 
     * @return array Lista de nomes de campos JSON
     */
    private function getJsonFields(): array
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