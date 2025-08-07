<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Controller de Autenticação
 * 
 * Gerencia todas as operações de autenticação do sistema:
 * - Login de usuários
 * - Registro de novos usuários
 * - Logout
 * - Validação de credenciais
 * 
 * Utiliza autenticação baseada em sessão para simplicidade
 * acadêmica, mas preparado para migração para tokens (Sanctum).
 * 
 * @author Sistema de Inconsistências
 * @version 1.0
 * @since 2025-08-06
 */
class AuthController extends Controller
{
    /**
     * Exibe a página de login
     * 
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showLoginForm()
    {
        // Se já estiver autenticado, redireciona para o painel
        if (Auth::check()) {
            return redirect()->route('inconsistencias.index');
        }

        return view('auth.login');
    }

    /**
     * Processa tentativa de login
     * 
     * Valida credenciais e autentica o usuário no sistema.
     * Em caso de sucesso, redireciona para o painel principal.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        // Validação dos dados de entrada
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'O campo email é obrigatório.',
            'email.email' => 'Por favor, insira um email válido.',
            'password.required' => 'O campo senha é obrigatório.',
            'password.min' => 'A senha deve ter pelo menos 6 caracteres.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados inválidos.',
                    'errors' => $validator->errors()
                ], 422);
            }

            return back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        // Tentativa de autenticação
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Log da ação para auditoria
            \Log::info('Usuário logado com sucesso', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Login realizado com sucesso.',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ],
                    'redirect_url' => route('inconsistencias.index')
                ]);
            }

            return redirect()
                ->intended(route('inconsistencias.index'))
                ->with('success', 'Bem-vindo(a), ' . $user->name . '!');
        }

        // Log de tentativa de login falhada
        \Log::warning('Tentativa de login falhada', [
            'email' => $request->email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciais inválidas. Verifique seu email e senha.',
            ], 401);
        }

        return back()
            ->withErrors(['email' => 'Credenciais inválidas. Verifique seu email e senha.'])
            ->withInput($request->except('password'));
    }

    /**
     * Exibe a página de registro
     * 
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showRegisterForm()
    {
        // Se já estiver autenticado, redireciona para o painel
        if (Auth::check()) {
            return redirect()->route('inconsistencias.index');
        }

        return view('auth.register');
    }

    /**
     * Processa registro de novo usuário
     * 
     * Valida dados, cria conta e autentica automaticamente.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        // Validação dos dados de registro
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|min:2',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'required|accepted',
        ], [
            'name.required' => 'O campo nome é obrigatório.',
            'name.min' => 'O nome deve ter pelo menos 2 caracteres.',
            'email.required' => 'O campo email é obrigatório.',
            'email.email' => 'Por favor, insira um email válido.',
            'email.unique' => 'Este email já está cadastrado no sistema.',
            'password.required' => 'O campo senha é obrigatório.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação da senha não confere.',
            'terms.accepted' => 'Você deve aceitar os termos de uso.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados inválidos.',
                    'errors' => $validator->errors()
                ], 422);
            }

            return back()
                ->withErrors($validator)
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        try {
            // Criação do usuário
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'email_verified_at' => now(), // Para simplicidade acadêmica
            ]);

            // Log da criação de conta
            \Log::info('Nova conta criada', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip()
            ]);

            // Autentica automaticamente após registro
            Auth::login($user);
            $request->session()->regenerate();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Conta criada com sucesso!',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ],
                    'redirect_url' => route('inconsistencias.index')
                ]);
            }

            return redirect()
                ->route('inconsistencias.index')
                ->with('success', 'Conta criada com sucesso! Bem-vindo(a), ' . $user->name . '!');

        } catch (\Exception $e) {
            \Log::error('Erro ao criar conta', [
                'error' => $e->getMessage(),
                'email' => $request->email,
                'ip' => $request->ip()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro interno. Tente novamente.',
                ], 500);
            }

            return back()
                ->withErrors(['email' => 'Erro interno. Tente novamente.'])
                ->withInput($request->except(['password', 'password_confirmation']));
        }
    }

    /**
     * Processa logout do usuário
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            // Log da ação de logout
            \Log::info('Usuário fez logout', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip()
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Logout realizado com sucesso.',
                'redirect_url' => route('auth.login')
            ]);
        }

        return redirect()
            ->route('auth.login')
            ->with('success', 'Logout realizado com sucesso.');
    }

    /**
     * Retorna dados do usuário autenticado (para API)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function user(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuário não autenticado.'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at->format('d/m/Y H:i'),
            ]
        ]);
    }

    /**
     * Verifica se usuário está autenticado (para Vue.js)
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function check()
    {
        return response()->json([
            'authenticated' => Auth::check(),
            'user' => Auth::check() ? [
                'id' => Auth::id(),
                'name' => Auth::user()->name,
                'email' => Auth::user()->email,
            ] : null
        ]);
    }

    // ========================================
    // MÉTODOS PARA API REST (JSON COM TOKENS)
    // ========================================

    /**
     * Login via API - Retorna JSON com token Sanctum
     * 
     * Autentica usuário e retorna token Sanctum para acesso à API.
     * Utilizado por aplicações SPA ou clientes mobile.
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function apiLogin(Request $request)
    {
        try {
            // Validação dos dados
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|string|min:6',
            ], [
                'email.required' => 'O email é obrigatório',
                'email.email' => 'O email deve ter um formato válido',
                'password.required' => 'A senha é obrigatória',
                'password.min' => 'A senha deve ter pelo menos 6 caracteres',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados de entrada inválidos',
                    'errors' => $validator->errors()
                ], 422);
            }

            $credentials = $request->only('email', 'password');

            // Tentativa de autenticação
            if (!Auth::attempt($credentials)) {
                \Log::warning('Tentativa de login falhada via API', [
                    'email' => $request->email,
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Credenciais inválidas',
                ], 401);
            }

            $user = Auth::user();

            // Gera token de acesso
            $token = $user->createToken('auth-token')->plainTextToken;

            // Log de sucesso
            \Log::info('Login realizado com sucesso via API', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Login realizado com sucesso',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'created_at' => $user->created_at,
                ],
                'token' => $token,
                'token_type' => 'Bearer'
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Erro durante login via API', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'email' => $request->email ?? 'N/A',
                'ip' => $request->ip()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor'
            ], 500);
        }
    }

    /**
     * Registro via API - Retorna JSON com token Sanctum
     * 
     * Registra novo usuário e retorna token Sanctum para acesso imediato.
     * Utilizado por aplicações SPA ou clientes mobile.
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function apiRegister(Request $request)
    {
        try {
            // Validação dos dados
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|min:2|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ], [
                'name.required' => 'O nome é obrigatório',
                'name.min' => 'O nome deve ter pelo menos 2 caracteres',
                'email.required' => 'O email é obrigatório',
                'email.email' => 'O email deve ter um formato válido',
                'email.unique' => 'Este email já está sendo usado',
                'password.required' => 'A senha é obrigatória',
                'password.min' => 'A senha deve ter pelo menos 8 caracteres',
                'password.confirmed' => 'A confirmação da senha não confere',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados de entrada inválidos',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Criação do usuário
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Gera token de acesso
            $token = $user->createToken('auth-token')->plainTextToken;

            // Log de sucesso
            \Log::info('Usuário registrado com sucesso via API', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Usuário registrado com sucesso',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'created_at' => $user->created_at,
                ],
                'token' => $token,
                'token_type' => 'Bearer'
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Erro durante registro via API', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'email' => $request->email ?? 'N/A',
                'ip' => $request->ip()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor'
            ], 500);
        }
    }

    /**
     * Logout via API - Invalida token atual
     * 
     * Remove o token de acesso atual do usuário.
     * Utilizado por aplicações SPA ou clientes mobile.
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function apiLogout(Request $request)
    {
        try {
            $user = $request->user();

            // Log da ação
            \Log::info('Usuário realizou logout via API', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            // Remove token atual
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Logout realizado com sucesso'
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Erro durante logout via API', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'user_id' => $request->user()?->id ?? 'N/A',
                'ip' => $request->ip()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor'
            ], 500);
        }
    }
}
