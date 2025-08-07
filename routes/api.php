<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\InconsistenciaController;
use App\Http\Controllers\Auth\AuthController;

/**
 * Rotas da API REST
 * 
 * Este arquivo define as rotas da API RESTful do sistema.
 * Todas as rotas aqui definidas são prefixadas automaticamente
 * com '/api' e aplicam o middleware 'api' por padrão.
 * 
 * Middleware aplicado:
 * - api: throttling, JSON responses, stateless
 * - auth:sanctum: autenticação via Sanctum (onde aplicável)
 * 
 * Formato de resposta: JSON
 * Versionamento: v1 (implícito)
 * 
 * @author Sistema de Inconsistências
 * @version 1.0
 * @since 2025-08-06
 */

/**
 * Endpoint principal: Listagem de inconsistências
 * 
 * GET /api/inconsistencias
 * 
 * Retorna uma lista paginada de inconsistências detectadas
 * no sistema, incluindo dados dos pacientes relacionados.
 * 
 * Parâmetros de Query:
 * - page: Página atual (padrão: 1)
 * - per_page: Itens por página (padrão: 10, máx: 100)
 * 
 * Resposta:
 * - 200: Lista paginada de inconsistências
 * - 500: Erro interno do servidor
 * 
 * Exemplo de uso:
 * GET /api/inconsistencias?page=1&per_page=20
 */
Route::get('/inconsistencias', [InconsistenciaController::class, 'index'])
    ->name('api.inconsistencias');

/**
 * ========================================
 * ROTAS DE AUTENTICAÇÃO - API
 * ========================================
 * 
 * Estas rotas lidam com autenticação via API REST,
 * retornando respostas JSON para clientes SPA/Mobile.
 * Utilizam Laravel Sanctum para geração de tokens.
 */

/**
 * Rotas públicas de autenticação (sem token necessário)
 */
Route::prefix('auth')->group(function () {

    /**
     * Login via API
     * POST /api/auth/login
     * 
     * Autentica usuário e retorna token de acesso
     * 
     * Body (JSON):
     * {
     *   "email": "usuario@example.com",
     *   "password": "senha123"
     * }
     * 
     * Resposta:
     * - 200: Login realizado com sucesso + token
     * - 401: Credenciais inválidas
     * - 422: Dados de entrada inválidos
     */
    Route::post('/login', [AuthController::class, 'apiLogin'])
        ->name('api.login');

    /**
     * Registro via API
     * POST /api/auth/register
     * 
     * Registra novo usuário e retorna token de acesso
     * 
     * Body (JSON):
     * {
     *   "name": "Nome Completo",
     *   "email": "usuario@example.com",
     *   "password": "senha123",
     *   "password_confirmation": "senha123"
     * }
     * 
     * Resposta:
     * - 201: Usuário criado com sucesso + token
     * - 422: Dados de entrada inválidos
     */
    Route::post('/register', [AuthController::class, 'apiRegister'])
        ->name('api.register');

});

/**
 * Rotas protegidas por autenticação Sanctum
 */
Route::middleware('auth:sanctum')->group(function () {

    /**
     * Logout via API
     * POST /api/auth/logout
     * 
     * Invalida o token atual do usuário
     * 
     * Headers:
     * Authorization: Bearer {token}
     * 
     * Resposta:
     * - 200: Logout realizado com sucesso
     * - 401: Token inválido/expirado
     */
    Route::post('/auth/logout', [AuthController::class, 'apiLogout'])
        ->name('api.logout');

    /**
     * Perfil do usuário autenticado
     * GET /api/user
     * 
     * Retorna dados do usuário atualmente autenticado
     * 
     * Headers:
     * Authorization: Bearer {token}
     * 
     * Resposta:
     * - 200: Dados do usuário
     * - 401: Token inválido/expirado
     */
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'user' => $request->user(),
            'message' => 'Usuário autenticado'
        ]);
    })->name('api.user');

});

/**
 * Rotas futuras (planejadas para próximas versões):
 * 
 * POST /api/inconsistencias/{id}/corrigir
 * - Marcar inconsistência como corrigida
 * 
 * GET /api/inconsistencias/{id}
 * - Detalhes de uma inconsistência específica
 * 
 * POST /api/inconsistencias/{id}/ignorar
 * - Marcar inconsistência como ignorada
 * 
 * GET /api/estatisticas
 * - Estatísticas gerais do sistema
 * 
 * POST /api/sync/ministerio
 * - Sincronizar dados com API do Ministério
 */