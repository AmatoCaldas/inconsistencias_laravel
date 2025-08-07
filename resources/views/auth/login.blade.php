@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="auth-form-container">

        <!-- Page Header -->
        <div class="text-center mb-4">
            <h2 class="h3 mb-2">Bem-vindo de volta!</h2>
            <p class="text-muted">Faça login para acessar o sistema</p>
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

        <!-- Login Form -->
        <form method="POST" action="{{ route('login.submit') }}" id="loginForm" novalidate>
            @csrf

            <!-- Email Field -->
            <div class="form-floating mb-3">
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                    placeholder="name@example.com" value="{{ old('email') }}" required autocomplete="email" autofocus>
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
                    name="password" placeholder="Password" required autocomplete="current-password">
                <label for="password">
                    <i class="bi bi-lock me-2"></i>Senha
                </label>
                <button type="button" class="password-toggle" tabindex="-1">
                    <i class="bi bi-eye"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                <label class="form-check-label" for="remember">
                    Lembrar de mim
                </label>
            </div>

            <!-- Submit Button -->
            <div class="d-grid gap-2 mb-4">
                <button type="submit" class="btn btn-primary btn-lg">
                    <span class="btn-text">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
                    </span>
                    <span class="loading-spinner">
                        <span class="spinner-border spinner-border-sm me-2" role="status">
                            <span class="visually-hidden">Carregando...</span>
                        </span>
                        Entrando...
                    </span>
                </button>
            </div>

        </form>

        <!-- Divider -->
        <div class="text-center mb-4">
            <hr class="my-4">
            <span class="bg-white px-3 text-muted">ou</span>
        </div>

        <!-- Register Link -->
        <div class="text-center">
            <p class="mb-2">Não tem uma conta?</p>
            <a href="{{ route('register') }}" class="btn btn-outline-secondary">
                <i class="bi bi-person-plus me-2"></i>Criar nova conta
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
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const loginForm = document.getElementById('loginForm');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');

            // Real-time validation
            emailInput.addEventListener('input', function () {
                validateEmail(this);
            });

            passwordInput.addEventListener('input', function () {
                validatePassword(this);
            });

            // Form submission validation
            loginForm.addEventListener('submit', function (e) {
                let isValid = true;

                // Validate email
                if (!validateEmail(emailInput)) {
                    isValid = false;
                }

                // Validate password
                if (!validatePassword(passwordInput)) {
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    VisualFeedback.showError('Por favor, corrija os erros no formulário antes de continuar.');
                }
            });

            function validateEmail(input) {
                const email = input.value.trim();
                const isValid = AuthValidator.isValidEmail(email);

                if (email && !isValid) {
                    input.classList.add('is-invalid');
                    return false;
                } else {
                    input.classList.remove('is-invalid');
                    return true;
                }
            }

            function validatePassword(input) {
                const password = input.value;
                const isValid = password.length >= 6;

                if (password && !isValid) {
                    input.classList.add('is-invalid');
                    return false;
                } else {
                    input.classList.remove('is-invalid');
                    return true;
                }
            }

            console.log('Página de login carregada com sucesso');
        });
    </script>
@endpush