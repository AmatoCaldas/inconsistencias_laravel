<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inconsistencia; // Model de Inconsistencia
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * Controller para API REST de Inconsistências
 * 
 * Este controller gerencia as operações relacionadas às inconsistências
 * detectadas nos dados de atendimento da API do Ministério da Saúde.
 * Fornece endpoints para consulta, listagem e gerenciamento das
 * inconsistências através de uma API RESTful.
 * 
 * Endpoints disponíveis:
 * - GET /api/inconsistencias - Lista paginada de inconsistências
 * 
 * @author Sistema de Inconsistências
 * @version 1.0
 * @since 2025-08-06
 */
class InconsistenciaController extends Controller
{
    /**
     * Retorna uma lista paginada de inconsistências
     * 
     * Este endpoint fornece uma listagem das inconsistências detectadas
     * no sistema, incluindo dados dos pacientes relacionados e informações
     * detalhadas sobre cada problema encontrado.
     * 
     * Funcionalidades:
     * - Paginação customizável (parâmetro per_page)
     * - Carregamento eager dos dados de atendimento relacionados
     * - Ordenação por data de detecção (mais recentes primeiro)
     * - Formatação específica para consumo do frontend
     * 
     * Parâmetros de Query:
     * - per_page: Número de itens por página (padrão: 10, máximo: 100)
     * - page: Página atual (padrão: 1)
     * 
     * Estrutura de Resposta:
     * ```json
     * {
     *   "data": [
     *     {
     *       "id": 1,
     *       "paciente_id": "12345",
     *       "nome_paciente": "João Silva",
     *       "detalhes": ["Descrição da inconsistência (Campo: cpf)"],
     *       "url_correcao": "https://sistema.gov.br/correcao/12345",
     *       "status": "pendente",
     *       "detectada_em": "06/08/2025 14:30"
     *     }
     *   ],
     *   "meta": {
     *     "current_page": 1,
     *     "from": 1,
     *     "last_page": 3,
     *     "path": "/api/inconsistencias",
     *     "per_page": 10,
     *     "to": 10,
     *     "total": 25
     *   }
     * }
     * ```
     *
     * @param Request $request Requisição HTTP com parâmetros de consulta
     * @return JsonResponse Resposta JSON com inconsistências paginadas
     */
    public function index(Request $request): JsonResponse
    {
        // Valida e define o número de itens por página
        $perPage = $request->get('per_page', 10);

        // Limita o máximo de itens por página para evitar sobrecarga
        $perPage = min(max((int) $perPage, 1), 100);

        try {
            // Busca as inconsistências com relacionamento eager loading
            // Inclui dados do registro de atendimento para evitar N+1 queries
            $inconsistencias = Inconsistencia::with('registroAtendimentoApi')
                ->orderBy('detectada_em', 'desc') // Mais recentes primeiro
                ->paginate($perPage);

            // Transforma os dados para o formato esperado pelo frontend
            $formattedInconsistencias = $inconsistencias->map(function ($inconsistencia) {
                return $this->formatarInconsistenciaParaApi($inconsistencia);
            });

            // Retorna resposta padronizada com dados e metadados de paginação
            return response()->json([
                'success' => true,
                'data' => $formattedInconsistencias,
                'meta' => $this->formatarMetadatasPaginacao($inconsistencias),
                'message' => 'Inconsistências recuperadas com sucesso'
            ]);

        } catch (\Exception $e) {
            // Log do erro para debugging (em produção)
            \Log::error('Erro ao recuperar inconsistências: ' . $e->getMessage(), [
                'request_params' => $request->all(),
                'stack_trace' => $e->getTraceAsString()
            ]);

            // Retorna resposta de erro padronizada
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor ao recuperar inconsistências',
                'error' => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Formata uma inconsistência individual para resposta da API
     * 
     * Converte o objeto Eloquent em um array com a estrutura
     * específica esperada pelo frontend, incluindo dados do
     * paciente relacionado e formatação de datas.
     * 
     * @param Inconsistencia $inconsistencia Model da inconsistência
     * @return array Array formatado para API
     */
    private function formatarInconsistenciaParaApi(Inconsistencia $inconsistencia): array
    {
        // Dados básicos da inconsistência
        $formatted = [
            'id' => $inconsistencia->id,
            'status' => $inconsistencia->status,
            'tipo_inconsistencia' => $inconsistencia->tipo_inconsistencia,
            'campo_afetado' => $inconsistencia->campo_afetado ?? 'N/A',
            'detectada_em' => $inconsistencia->detectada_em->format('d/m/Y H:i'),
            'corrigida_em' => $inconsistencia->corrigida_em?->format('d/m/Y H:i'),
        ];

        // Dados do paciente (se disponível)
        if ($inconsistencia->registroAtendimentoApi) {
            $registro = $inconsistencia->registroAtendimentoApi;

            $formatted['paciente_id'] = $registro->co_atendimento ?? 'N/A';
            $formatted['nome_paciente'] = $this->obterNomePaciente($registro);
            $formatted['unidade'] = $registro->unidade ?? 'N/A';
        } else {
            // Dados padrão quando não há registro relacionado
            $formatted['paciente_id'] = 'N/A';
            $formatted['nome_paciente'] = 'Registro não encontrado';
            $formatted['unidade'] = 'N/A';
        }

        // Detalhes da inconsistência
        $formatted['detalhes'] = $this->construirDetalhesInconsistencia($inconsistencia);

        // URL de correção
        $formatted['url_correcao'] = $inconsistencia->url_correcao ?? '#';

        return $formatted;
    }

    /**
     * Obtém o nome do paciente priorizando nome social
     * 
     * @param mixed $registro Registro de atendimento
     * @return string Nome para exibição
     */
    private function obterNomePaciente($registro): string
    {
        // Prioriza nome social, depois civil, depois padrão
        return $registro->no_social
            ?? $registro->no_civil
            ?? 'Nome não informado';
    }

    /**
     * Constrói array de detalhes da inconsistência
     * 
     * Combina a descrição principal com informações sobre
     * o campo afetado e valores quando disponíveis.
     * 
     * @param Inconsistencia $inconsistencia
     * @return array Array de strings com detalhes
     */
    private function construirDetalhesInconsistencia(Inconsistencia $inconsistencia): array
    {
        $detalhes = [];

        // Descrição principal
        $descricaoPrincipal = $inconsistencia->descricao ?? 'Inconsistência detectada';

        // Adiciona informação do campo se disponível
        if ($inconsistencia->campo_afetado) {
            $descricaoPrincipal .= " (Campo: {$inconsistencia->campo_afetado})";
        }

        $detalhes[] = $descricaoPrincipal;

        // Adiciona detalhes de valor atual vs esperado se disponível
        if ($inconsistencia->valor_atual || $inconsistencia->valor_esperado) {
            $detalheValor = "Valor atual: " . ($inconsistencia->valor_atual ?? 'Vazio');

            if ($inconsistencia->valor_esperado) {
                $detalheValor .= " | Esperado: {$inconsistencia->valor_esperado}";
            }

            $detalhes[] = $detalheValor;
        }

        return $detalhes;
    }

    /**
     * Formata metadados de paginação para resposta da API
     * 
     * Extrai informações relevantes do objeto LengthAwarePaginator
     * e retorna em formato padronizado para o frontend.
     * 
     * @param \Illuminate\Pagination\LengthAwarePaginator $paginacao
     * @return array Metadados formatados
     */
    private function formatarMetadatasPaginacao($paginacao): array
    {
        return [
            'current_page' => $paginacao->currentPage(),
            'from' => $paginacao->firstItem(),
            'last_page' => $paginacao->lastPage(),
            'path' => $paginacao->path(),
            'per_page' => $paginacao->perPage(),
            'to' => $paginacao->lastItem(),
            'total' => $paginacao->total(),
            'has_more_pages' => $paginacao->hasMorePages(),
            'next_page_url' => $paginacao->nextPageUrl(),
            'prev_page_url' => $paginacao->previousPageUrl()
        ];
    }
}