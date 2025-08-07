<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\InconsistenciaController;
use App\Http\Controllers\Auth\AuthController;

/**
 * Rotas Web da Aplicação
 * 
 * Este arquivo define as rotas acessíveis via navegador web.
 * As rotas são configuradas para fornecer tanto páginas estáticas
 * quanto interfaces para o Single Page Application (SPA) Vue.js.
 * 
 * Middleware aplicado: web (sessions, CSRF, cookies)
 * 
 * @author Sistema de Inconsistências
 * @version 1.0
 * @since 2025-08-06
 */

/**
 * Rota raiz - Landing page do sistema
 * 
 * Exibe a página de boas-vindas padrão do Laravel
 * com informações básicas sobre o framework.
 */
Route::get('/', function () {
    return view('welcome');
});

/**
 * Rota de teste - Hello World
 * 
 * Rota simples para verificar se o sistema está funcionando.
 * Útil para testes de conectividade e debugging básico.
 */
Route::get('/hello', function () {
    return 'Hello World!';
});

/**
 * Rota principal do painel de inconsistências
 * 
 * Esta é a rota principal da aplicação que carrega o SPA Vue.js.
 * O frontend Vue.js então faz requisições AJAX para a API REST
 * para carregar os dados de inconsistências.
 * 
 * Features:
 * - Interface responsiva Bootstrap 5
 * - Componente Vue.js para listagem
 * - Paginação de resultados
 * - Tooltips informativos
 */
Route::get('/inconsistencias-painel', function () {
    return view('inconsistencias.index');
})->name('inconsistencias.index');

/**
 * Rota de API para inconsistências (duplicada para compatibilidade)
 * 
 * Esta rota duplica a funcionalidade da API REST mas é acessível
 * via GET web. Mantida para compatibilidade e testes diretos
 * no navegador.
 * 
 * Nota: Para uso em produção, prefira as rotas em api.php
 */
Route::get('/api/inconsistencias', [InconsistenciaController::class, 'index'])
    ->name('api.inconsistencias');

/**
 * ========================================
 * ROTAS DE AUTENTICAÇÃO - WEB
 * ========================================
 * 
 * Estas rotas lidam com o sistema de autenticação
 * da aplicação, incluindo login, registro e logout.
 * Todas retornam views HTML para navegação web.
 */

/**
 * Rotas públicas (sem autenticação necessária)
 */
Route::middleware('guest')->group(function () {

    /**
     * Página de Login
     * Exibe o formulário de login para usuários não autenticados
     */
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    /**
     * Processar Login
     * Processa a tentativa de login via POST
     */
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    /**
     * Página de Registro
     * Exibe o formulário de registro para novos usuários
     */
    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    /**
     * Processar Registro
     * Processa o registro de novo usuário via POST
     */
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});

/**
 * Rotas protegidas (necessário estar autenticado)
 */
Route::middleware('auth')->group(function () {

    /**
     * Logout
     * Realiza logout do usuário e redireciona
     */
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    /**
     * Dashboard/Home autenticado
     * Redireciona usuários autenticados para o painel
     */
    Route::get('/dashboard', function () {
        return redirect()->route('inconsistencias.index');
    })->name('dashboard');

});