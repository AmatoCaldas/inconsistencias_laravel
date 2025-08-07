<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/auth.js'])
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
    <!-- Container principal -->
    <div class="container-fluid vh-100">
        <div class="row h-100">
            
            <!-- Coluna esquerda - Informações do sistema -->
            <div class="col-lg-7 d-none d-lg-flex bg-gradient-primary text-white p-0">
                <div class="d-flex flex-column justify-content-center align-items-center w-100 p-5">
                    <div class="text-center mb-5">
                        <i class="bi bi-shield-check display-1 mb-4"></i>
                        <h1 class="fw-bold mb-3">Sistema de Inconsistências</h1>
                        <p class="lead mb-4">
                            Plataforma integrada para detecção e correção de inconsistências 
                            nos dados de atendimento do Ministério da Saúde.
                        </p>
                    </div>
                    
                    <!-- Features destacadas -->
                    <div class="row g-4 mt-4">
                        <div class="col-md-6">
                            <div class="text-center">
                                <i class="bi bi-graph-up-arrow fs-1 mb-3"></i>
                                <h5>Análise Inteligente</h5>
                                <p class="small">Detecção automática de inconsistências em tempo real</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-center">
                                <i class="bi bi-people-fill fs-1 mb-3"></i>
                                <h5>Interface Intuitiva</h5>
                                <p class="small">Painel moderno e responsivo para gestão eficiente</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Coluna direita - Formulário de login -->
            <div class="col-lg-5 d-flex align-items-center justify-content-center p-4">
                <div class="w-100" style="max-width: 400px;">
                    
                    <!-- Cabeçalho mobile -->
                    <div class="text-center d-lg-none mb-4">
                        <i class="bi bi-shield-check text-primary" style="font-size: 3rem;"></i>
                        <h2 class="text-primary fw-bold">Sistema de Inconsistências</h2>
                    </div>
                    
                    <!-- Card de login -->
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <h3 class="fw-bold text-dark">Bem-vindo de volta!</h3>
                                <p class="text-muted">Entre com suas credenciais para continuar</p>
                            </div>

                            <!-- Mensagens de feedback -->
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if (session('warning'))
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <!-- Formulário de login -->
                            <form method="POST" action="{{ route('auth.login') }}" id="loginForm">
                                @csrf
                                
                                <!-- Campo Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">
                                        <i class="bi bi-envelope me-1"></i>Email
                                    </label>
                                    <input type="email" 
                                           class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           placeholder="seu@email.com"
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Campo Senha -->
                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold">
                                        <i class="bi bi-lock me-1"></i>Senha
                                    </label>
                                    <div class="input-group">
                                        <input type="password" 
                                               class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                               id="password" 
                                               name="password" 
                                               placeholder="Digite sua senha"
                                               required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="bi bi-eye" id="toggleIcon"></i>
                                        </button>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Lembrar-me -->
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label text-muted" for="remember">
                                        Lembrar-me neste dispositivo
                                    </label>
                                </div>

                                <!-- Botão de login -->
                                <div class="d-grid mb-3">
                                    <button type="submit" class="btn btn-primary btn-lg" id="loginBtn">
                                        <span class="btn-text">
                                            <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
                                        </span>
                                        <span class="btn-loading d-none">
                                            <span class="spinner-border spinner-border-sm me-2"></span>Entrando...
                                        </span>
                                    </button>
                                </div>
                            </form>

                            <!-- Links adicionais -->
                            <div class="text-center">
                                <p class="text-muted mb-2">Não tem uma conta?</p>
                                <a href="{{ route('auth.register') }}" class="btn btn-outline-primary">
                                    <i class="bi bi-person-plus me-1"></i>Criar conta
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="text-center mt-4">
                        <small class="text-muted">
                            © 2025 Sistema de Inconsistências. 
                            <br class="d-sm-none">
                            Projeto Acadêmico.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts inline para funcionalidades específicas -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle de senha
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (togglePassword) {
                togglePassword.addEventListener('click', function() {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    toggleIcon.classList.toggle('bi-eye');
                    toggleIcon.classList.toggle('bi-eye-slash');
                });
            }

            // Animação de loading no botão
            const loginForm = document.getElementById('loginForm');
            const loginBtn = document.getElementById('loginBtn');

            if (loginForm) {
                loginForm.addEventListener('submit', function() {
                    const btnText = loginBtn.querySelector('.btn-text');
                    const btnLoading = loginBtn.querySelector('.btn-loading');
                    
                    btnText.classList.add('d-none');
                    btnLoading.classList.remove('d-none');
                    loginBtn.disabled = true;
                });
            }
        });
    </script>
</body>

</html>
