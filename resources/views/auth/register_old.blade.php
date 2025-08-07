<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Criar Conta - {{ config('app.name') }}</title>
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
                        <i class="bi bi-person-plus-fill display-1 mb-4"></i>
                        <h1 class="fw-bold mb-3">Junte-se a nós!</h1>
                        <p class="lead mb-4">
                            Crie sua conta e tenha acesso completo ao sistema de 
                            detecção de inconsistências mais avançado do mercado.
                        </p>
                    </div>
                    
                    <!-- Benefícios destacados -->
                    <div class="row g-4 mt-4">
                        <div class="col-md-6">
                            <div class="text-center">
                                <i class="bi bi-lightning-charge-fill fs-1 mb-3"></i>
                                <h5>Rápido e Eficiente</h5>
                                <p class="small">Processamento em tempo real com alta performance</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-center">
                                <i class="bi bi-shield-lock-fill fs-1 mb-3"></i>
                                <h5>Seguro e Confiável</h5>
                                <p class="small">Dados protegidos com criptografia de ponta</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Coluna direita - Formulário de registro -->
            <div class="col-lg-5 d-flex align-items-center justify-content-center p-4">
                <div class="w-100" style="max-width: 400px;">
                    
                    <!-- Cabeçalho mobile -->
                    <div class="text-center d-lg-none mb-4">
                        <i class="bi bi-shield-check text-primary" style="font-size: 3rem;"></i>
                        <h2 class="text-primary fw-bold">Sistema de Inconsistências</h2>
                    </div>
                    
                    <!-- Card de registro -->
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <h3 class="fw-bold text-dark">Criar Nova Conta</h3>
                                <p class="text-muted">Preencha os dados abaixo para começar</p>
                            </div>

                            <!-- Mensagens de feedback -->
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                                    <strong>Ops! Alguns campos precisam de atenção:</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <!-- Formulário de registro -->
                            <form method="POST" action="{{ route('auth.register') }}" id="registerForm">
                                @csrf
                                
                                <!-- Campo Nome -->
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold">
                                        <i class="bi bi-person me-1"></i>Nome Completo
                                    </label>
                                    <input type="text" 
                                           class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                           placeholder="Seu nome completo"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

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
                                               placeholder="Mínimo 8 caracteres"
                                               required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="bi bi-eye" id="toggleIcon"></i>
                                        </button>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Indicador de força da senha -->
                                    <div class="mt-2">
                                        <div class="password-strength" id="passwordStrength">
                                            <div class="strength-bar">
                                                <div class="strength-fill" id="strengthFill"></div>
                                            </div>
                                            <small class="strength-text" id="strengthText">Digite uma senha</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Campo Confirmar Senha -->
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label fw-semibold">
                                        <i class="bi bi-lock-fill me-1"></i>Confirmar Senha
                                    </label>
                                    <input type="password" 
                                           class="form-control form-control-lg" 
                                           id="password_confirmation" 
                                           name="password_confirmation" 
                                           placeholder="Digite novamente sua senha"
                                           required>
                                    <div class="mt-2">
                                        <small class="password-match" id="passwordMatch"></small>
                                    </div>
                                </div>

                                <!-- Termos de uso -->
                                <div class="form-check mb-4">
                                    <input class="form-check-input @error('terms') is-invalid @enderror" 
                                           type="checkbox" 
                                           name="terms" 
                                           id="terms"
                                           {{ old('terms') ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="terms">
                                        Eu aceito os 
                                        <a href="#" class="text-primary" data-bs-toggle="modal" data-bs-target="#termsModal">
                                            termos de uso
                                        </a> 
                                        e política de privacidade
                                    </label>
                                    @error('terms')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Botão de registro -->
                                <div class="d-grid mb-3">
                                    <button type="submit" class="btn btn-primary btn-lg" id="registerBtn" disabled>
                                        <span class="btn-text">
                                            <i class="bi bi-person-plus me-2"></i>Criar Conta
                                        </span>
                                        <span class="btn-loading d-none">
                                            <span class="spinner-border spinner-border-sm me-2"></span>Criando...
                                        </span>
                                    </button>
                                </div>
                            </form>

                            <!-- Links adicionais -->
                            <div class="text-center">
                                <p class="text-muted mb-2">Já tem uma conta?</p>
                                <a href="{{ route('auth.login') }}" class="btn btn-outline-primary">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>Fazer Login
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

    <!-- Modal de Termos de Uso -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">
                        <i class="bi bi-file-text me-2"></i>Termos de Uso - Projeto Acadêmico
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Natureza Acadêmica</h6>
                    <p>Este sistema foi desenvolvido exclusivamente para fins educacionais e demonstração de competências técnicas.</p>
                    
                    <h6>2. Uso dos Dados</h6>
                    <p>Os dados inseridos são utilizados apenas para demonstração das funcionalidades do sistema. Não inserir informações pessoais reais.</p>
                    
                    <h6>3. Responsabilidades</h6>
                    <p>O usuário concorda em utilizar o sistema de forma responsável e para os fins acadêmicos propostos.</p>
                    
                    <h6>4. Privacidade</h6>
                    <p>Este sistema não coleta dados pessoais para fins comerciais. Todos os dados são tratados conforme a LGPD.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- CSS inline para componentes específicos -->
    <style>
        .password-strength {
            margin-top: 8px;
        }
        
        .strength-bar {
            height: 4px;
            background-color: #e9ecef;
            border-radius: 2px;
            overflow: hidden;
        }
        
        .strength-fill {
            height: 100%;
            width: 0%;
            transition: width 0.3s ease, background-color 0.3s ease;
            border-radius: 2px;
        }
        
        .strength-text {
            display: block;
            margin-top: 4px;
            font-size: 0.875rem;
        }
        
        .password-match {
            font-size: 0.875rem;
        }
        
        .password-match.match {
            color: #198754;
        }
        
        .password-match.no-match {
            color: #dc3545;
        }
    </style>

    <!-- Scripts inline para funcionalidades específicas -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');
            const passwordConfirmation = document.getElementById('password_confirmation');
            const toggleIcon = document.getElementById('toggleIcon');
            const termsCheckbox = document.getElementById('terms');
            const registerBtn = document.getElementById('registerBtn');
            const registerForm = document.getElementById('registerForm');

            // Toggle de senha
            if (togglePassword) {
                togglePassword.addEventListener('click', function() {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    passwordConfirmation.setAttribute('type', type);
                    toggleIcon.classList.toggle('bi-eye');
                    toggleIcon.classList.toggle('bi-eye-slash');
                });
            }

            // Verificador de força da senha
            if (password) {
                password.addEventListener('input', function() {
                    checkPasswordStrength(this.value);
                    checkPasswordMatch();
                    validateForm();
                });
            }

            // Verificador de confirmação de senha
            if (passwordConfirmation) {
                passwordConfirmation.addEventListener('input', function() {
                    checkPasswordMatch();
                    validateForm();
                });
            }

            // Validação de termos
            if (termsCheckbox) {
                termsCheckbox.addEventListener('change', validateForm);
            }

            // Função para verificar força da senha
            function checkPasswordStrength(password) {
                const strengthFill = document.getElementById('strengthFill');
                const strengthText = document.getElementById('strengthText');
                
                if (!strengthFill || !strengthText) return;

                let strength = 0;
                let text = '';
                let color = '';

                if (password.length >= 8) strength += 25;
                if (password.match(/[a-z]/)) strength += 25;
                if (password.match(/[A-Z]/)) strength += 25;
                if (password.match(/[0-9]/)) strength += 25;

                if (password.length === 0) {
                    text = 'Digite uma senha';
                    color = '#e9ecef';
                } else if (strength < 50) {
                    text = 'Senha fraca';
                    color = '#dc3545';
                } else if (strength < 75) {
                    text = 'Senha média';
                    color = '#ffc107';
                } else {
                    text = 'Senha forte';
                    color = '#198754';
                }

                strengthFill.style.width = strength + '%';
                strengthFill.style.backgroundColor = color;
                strengthText.textContent = text;
                strengthText.style.color = color;
            }

            // Função para verificar confirmação de senha
            function checkPasswordMatch() {
                const passwordMatch = document.getElementById('passwordMatch');
                if (!passwordMatch) return;

                const pass1 = password.value;
                const pass2 = passwordConfirmation.value;

                if (pass2.length === 0) {
                    passwordMatch.textContent = '';
                    passwordMatch.className = 'password-match';
                } else if (pass1 === pass2) {
                    passwordMatch.textContent = '✓ Senhas coincidem';
                    passwordMatch.className = 'password-match match';
                } else {
                    passwordMatch.textContent = '✗ Senhas não coincidem';
                    passwordMatch.className = 'password-match no-match';
                }
            }

            // Função para validar formulário
            function validateForm() {
                const name = document.getElementById('name').value;
                const email = document.getElementById('email').value;
                const pass1 = password.value;
                const pass2 = passwordConfirmation.value;
                const terms = termsCheckbox.checked;

                const isValid = name.length >= 2 &&
                               email.includes('@') &&
                               pass1.length >= 8 &&
                               pass1 === pass2 &&
                               terms;

                registerBtn.disabled = !isValid;
            }

            // Animação de loading no botão
            if (registerForm) {
                registerForm.addEventListener('submit', function() {
                    const btnText = registerBtn.querySelector('.btn-text');
                    const btnLoading = registerBtn.querySelector('.btn-loading');
                    
                    btnText.classList.add('d-none');
                    btnLoading.classList.remove('d-none');
                    registerBtn.disabled = true;
                });
            }

            // Validação inicial
            validateForm();
        });
    </script>
</body>

</html>
