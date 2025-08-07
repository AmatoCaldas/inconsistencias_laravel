<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware de Autenticação Customizado
 * 
 * Verifica se o usuário está autenticado antes de permitir
 * acesso a rotas protegidas. Lida tanto com requisições web
 * quanto AJAX/API, retornando respostas apropriadas.
 * 
 * @author Sistema de Inconsistências
 * @version 1.0
 * @since 2025-08-06
 */
class AuthenticateUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica se o usuário está autenticado
        if (!Auth::check()) {

            // Log da tentativa de acesso não autorizado
            \Log::warning('Tentativa de acesso não autorizado', [
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'referer' => $request->header('referer')
            ]);

            // Para requisições AJAX/API, retorna JSON
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não autenticado. Faça login para continuar.',
                    'redirect_url' => route('auth.login')
                ], 401);
            }

            // Para requisições web, redireciona para login
            return redirect()
                ->guest(route('auth.login'))
                ->with('warning', 'Você precisa fazer login para acessar esta página.');
        }

        // Log de acesso autorizado (apenas para auditoria em desenvolvimento)
        if (config('app.debug')) {
            \Log::info('Acesso autorizado', [
                'user_id' => Auth::id(),
                'url' => $request->fullUrl(),
                'method' => $request->method()
            ]);
        }

        return $next($request);
    }
}
