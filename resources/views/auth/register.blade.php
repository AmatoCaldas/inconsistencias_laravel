@extends('layouts.auth')

@section('title', 'Criar Conta')

@section('content')
    <div class="auth-form-container">

        <!-- Page Header -->
        <div class="text-center mb-4">
            <h2 class="h3 mb-2">Criar Nova Conta</h2>
            <p class="text-muted">Registre-se para acessar o sistema</p>
        </div>

        <!-- Error Messages -->
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Success Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Register Form -->
        <form method="POST" action="{{ route('register.submit') }}" id="registerForm" novalidate>
            @csrf

            <!-- Name Field -->
            <div class="form-floating mb-3">
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    placeholder="Nome Completo" value="{{ old('name') }}" required autocomplete="name" autofocus>
                <label for="name">
                    <i class="bi bi-person me-2"></i>Nome Completo
                </label>
                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Email Field -->
            <div class="form-floating mb-3">
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                    placeholder="name@example.com" value="{{ old('email') }}" required autocomplete="email">
                <label for="email">
                    <i class="bi bi-envelope me-2"></i>Email
                </label>
                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="form-floating mb-3 position-relative">
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    name="password" placeholder="Password" required autocomplete="new-password">
                <label for="password">
                    <i class="bi bi-lock me-2"></i>Senha
                </label>
                <button type="button" class="password-toggle" data-target="password" tabindex="-1">
                    <i class="bi bi-eye"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password Strength Meter -->
            <div class="mb-3">
                <div class="password-strength">
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar" role="progressbar" style="width: 0%" id="passwordStrengthBar"></div>
                    </div>
                    <small class="text-muted mt-1 d-block" id="passwordStrengthText">Digite uma senha para ver a
                        força</small>
                </div>
            </div>

            <!-- Password Confirmation Field -->
            <div class="form-floating mb-3 position-relative">
                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                    id="password_confirmation" name="password_confirmation" placeholder="Confirmar Senha" required
                    autocomplete="new-password">
                <label for="password_confirmation">
                    <i class="bi bi-lock-fill me-2"></i>Confirmar Senha
                </label>
                <button type="button" class="password-toggle" data-target="password_confirmation" tabindex="-1">
                    <i class="bi bi-eye"></i>
                </button>
                @error('password_confirmation')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
                <div class="invalid-feedback" id="passwordMatchError" style="display: none;">
                    As senhas não coincidem
                </div>
            </div>

            <!-- Terms and Privacy -->
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="terms" name="terms" value="1" required>
                <label class="form-check-label" for="terms">
                    Eu concordo com os
                    <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal" class="link-primary">
                        Termos de Uso
                    </a>
                    e
                    <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal" class="link-primary">
                        Política de Privacidade
                    </a>
                </label>
                <div class="invalid-feedback">
                    Você deve aceitar os termos para continuar
                </div>
            </div>

            <!-- Submit Button -->
            <div class="d-grid gap-2 mb-4">
                <button type="submit" class="btn btn-primary btn-lg" id="submitButton" disabled>
                    <span class="btn-text">
                        <i class="bi bi-person-plus me-2"></i>Criar Conta
                    </span>
                    <span class="loading-spinner">
                        <span class="spinner-border spinner-border-sm me-2" role="status">
                            <span class="visually-hidden">Carregando...</span>
                        </span>
                        Criando conta...
                    </span>
                </button>
            </div>

        </form>

        <!-- Divider -->
        <div class="text-center mb-4">
            <hr class="my-4">
            <span class="bg-white px-3 text-muted">ou</span>
        </div>

        <!-- Login Link -->
        <div class="text-center">
            <p class="mb-2">Já tem uma conta?</p>
            <a href="{{ route('login') }}" class="btn btn-outline-secondary">
                <i class="bi bi-box-arrow-in-right me-2"></i>Fazer Login
            </a>
        </div>

        <!-- Additional Links -->
        <div class="text-center mt-4">
            <small class="text-muted">
                <a href="{{ route('inconsistencias.index') }}" class="link-primary">
                    <i class="bi bi-arrow-left me-1"></i>Voltar ao sistema
                </a>
            </small>
        </div>

    </div>

    <!-- Terms Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">
                        <i class="bi bi-file-text me-2"></i>Termos de Uso
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Aceitação dos Termos</h6>
                    <p class="mb-3">
                        Ao acessar e usar este sistema, você concorda em cumprir estes termos de uso
                        e todas as leis e regulamentos aplicáveis.
                    </p>

                    <h6>2. Uso do Sistema</h6>
                    <p class="mb-3">
                        Este sistema é destinado exclusivamente para fins institucionais de controle
                        e monitoramento de qualidade de dados. O acesso é restrito a usuários autorizados.
                    </p>

                    <h6>3. Responsabilidades do Usuário</h6>
                    <ul class="mb-3">
                        <li>Manter a confidencialidade das credenciais de acesso</li>
                        <li>Usar o sistema apenas para fins autorizados</li>
                        <li>Não compartilhar dados sensíveis fora do ambiente autorizado</li>
                        <li>Reportar qualquer uso inadequado do sistema</li>
                    </ul>

                    <h6>4. Limitações</h6>
                    <p class="mb-3">
                        O sistema é fornecido "como está" para fins específicos de controle de qualidade.
                        Não garantimos disponibilidade contínua ou ausência de erros.
                    </p>

                    <h6>5. Alterações nos Termos</h6>
                    <p class="mb-0">
                        Reservamo-nos o direito de modificar estes termos a qualquer momento.
                        As alterações entrarão em vigor imediatamente após a publicação.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="button" class="btn btn-primary" onclick="acceptTerms()">
                        <i class="bi bi-check-circle me-2"></i>Aceito os Termos
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Privacy Modal -->
    <div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="privacyModalLabel">
                        <i class="bi bi-shield-lock me-2"></i>Política de Privacidade
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Coleta de Informações</h6>
                    <p class="mb-3">
                        Coletamos apenas as informações necessárias para o funcionamento do sistema:
                        nome, email e dados de acesso para autenticação.
                    </p>

                    <h6>2. Uso das Informações</h6>
                    <p class="mb-3">
                        Os dados pessoais são utilizados exclusivamente para:
                    </p>
                    <ul class="mb-3">
                        <li>Autenticação e controle de acesso</li>
                        <li>Auditoria de segurança</li>
                        <li>Comunicações relacionadas ao sistema</li>
                        <li>Melhorias na qualidade do serviço</li>
                    </ul>

                    <h6>3. Proteção de Dados</h6>
                    <p class="mb-3">
                        Implementamos medidas de segurança técnicas e organizacionais para proteger
                        seus dados contra acesso não autorizado, alteração, divulgação ou destruição.
                    </p>

                    <h6>4. Compartilhamento de Dados</h6>
                    <p class="mb-3">
                        Não compartilhamos, vendemos ou alugamos suas informações pessoais para terceiros,
                        exceto quando requerido por lei.
                    </p>

                    <h6>5. Seus Direitos</h6>
                    <p class="mb-3">
                        Você tem o direito de acessar, corrigir ou solicitar a exclusão de seus dados pessoais.
                        Entre em contato conosco para exercer esses direitos.
                    </p>

                    <h6>6. Cookies e Tecnologias Similares</h6>
                    <p class="mb-0">
                        Utilizamos cookies essenciais para o funcionamento do sistema, incluindo
                        sessões de usuário e proteção CSRF.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="button" class="btn btn-primary" onclick="acceptTerms()">
                        <i class="bi bi-check-circle me-2"></i>Aceito a Política
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const registerForm = document.getElementById('registerForm');
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const passwordConfirmationInput = document.getElementById('password_confirmation');
            const termsCheckbox = document.getElementById('terms');
            const submitButton = document.getElementById('submitButton');
            const passwordStrengthBar = document.getElementById('passwordStrengthBar');
            const passwordStrengthText = document.getElementById('passwordStrengthText');

            // Password visibility toggles
            const passwordToggles = document.querySelectorAll('.password-toggle');
            passwordToggles.forEach(toggle => {
                toggle.addEventListener('click', function () {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    const icon = this.querySelector('i');

                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                });
            });

            // Password strength checking
            passwordInput.addEventListener('input', function () {
                const strength = AuthValidator.checkPasswordStrength(this.value);

                passwordStrengthBar.style.width = strength.score + '%';
                passwordStrengthBar.style.backgroundColor = strength.color;
                passwordStrengthText.textContent = strength.text;
                passwordStrengthText.style.color = strength.color;

                if (strength.feedback.length > 0) {
                    passwordStrengthText.textContent += ' - Falta: ' + strength.feedback.join(', ');
                }

                validatePasswordMatch();
                checkFormValidity();
            });

            // Password confirmation validation
            passwordConfirmationInput.addEventListener('input', function () {
                validatePasswordMatch();
                checkFormValidity();
            });

            // Real-time validation for other fields
            nameInput.addEventListener('input', function () {
                validateName(this);
                checkFormValidity();
            });

            emailInput.addEventListener('input', function () {
                validateEmail(this);
                checkFormValidity();
            });

            termsCheckbox.addEventListener('change', function () {
                checkFormValidity();
            });

            // Form submission validation
            registerForm.addEventListener('submit', function (e) {
                let isValid = true;

                if (!validateName(nameInput)) isValid = false;
                if (!validateEmail(emailInput)) isValid = false;
                if (!validatePassword(passwordInput)) isValid = false;
                if (!validatePasswordMatch()) isValid = false;
                if (!termsCheckbox.checked) {
                    termsCheckbox.classList.add('is-invalid');
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    VisualFeedback.showError('Por favor, corrija os erros no formulário antes de continuar.');
                }
            });

            function validateName(input) {
                const isValid = AuthValidator.isValidName(input.value);

                if (input.value && !isValid) {
                    input.classList.add('is-invalid');
                    return false;
                } else {
                    input.classList.remove('is-invalid');
                    return true;
                }
            }

            function validateEmail(input) {
                const isValid = AuthValidator.isValidEmail(input.value);

                if (input.value && !isValid) {
                    input.classList.add('is-invalid');
                    return false;
                } else {
                    input.classList.remove('is-invalid');
                    return true;
                }
            }

            function validatePassword(input) {
                const strength = AuthValidator.checkPasswordStrength(input.value);
                const isValid = strength.score >= 50; // Minimum medium strength

                if (input.value && !isValid) {
                    input.classList.add('is-invalid');
                    return false;
                } else {
                    input.classList.remove('is-invalid');
                    return true;
                }
            }

            function validatePasswordMatch() {
                const match = passwordInput.value === passwordConfirmationInput.value;
                const errorDiv = document.getElementById('passwordMatchError');

                if (passwordConfirmationInput.value && !match) {
                    passwordConfirmationInput.classList.add('is-invalid');
                    errorDiv.style.display = 'block';
                    return false;
                } else {
                    passwordConfirmationInput.classList.remove('is-invalid');
                    errorDiv.style.display = 'none';
                    return true;
                }
            }

            function checkFormValidity() {
                const isNameValid = AuthValidator.isValidName(nameInput.value);
                const isEmailValid = AuthValidator.isValidEmail(emailInput.value);
                const isPasswordValid = AuthValidator.checkPasswordStrength(passwordInput.value).score >= 50;
                const isPasswordMatch = passwordInput.value === passwordConfirmationInput.value;
                const isTermsAccepted = termsCheckbox.checked;

                const isFormValid = isNameValid && isEmailValid && isPasswordValid &&
                    isPasswordMatch && isTermsAccepted &&
                    nameInput.value && emailInput.value && passwordInput.value && passwordConfirmationInput.value;

                submitButton.disabled = !isFormValid;

                if (isFormValid) {
                    submitButton.classList.remove('btn-secondary');
                    submitButton.classList.add('btn-primary');
                } else {
                    submitButton.classList.remove('btn-primary');
                    submitButton.classList.add('btn-secondary');
                }
            }

            console.log('Página de registro carregada com sucesso');
        });

        // Function to accept terms from modal
        function acceptTerms() {
            const termsCheckbox = document.getElementById('terms');
            termsCheckbox.checked = true;
            termsCheckbox.classList.remove('is-invalid');

            // Close modals
            const termsModal = bootstrap.Modal.getInstance(document.getElementById('termsModal'));
            const privacyModal = bootstrap.Modal.getInstance(document.getElementById('privacyModal'));

            if (termsModal) termsModal.hide();
            if (privacyModal) privacyModal.hide();

            // Trigger form validation check
            const event = new Event('input', {
                bubbles: true
            });
            document.getElementById('registerForm').dispatchEvent(event);
        }
    </script>
@endpush