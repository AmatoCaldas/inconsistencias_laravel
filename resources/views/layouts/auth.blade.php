<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Autenticação') - {{ config('app.name', 'Sistema de Inconsistências') }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/auth.js'])

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px 0;
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
        }

        .left-panel {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9));
            color: white;
            min-height: 500px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cg fill-opacity='0.1'%3E%3Cpolygon fill='%23fff' points='50 0 60 40 100 50 60 60 50 100 40 60 0 50 40 40'/%3E%3C/g%3E%3C/svg%3E") repeat;
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        .left-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 40px;
        }

        .logo-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .form-control {
            border-radius: 12px;
            border: 2px solid #e9ecef;
            padding: 12px 16px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-outline-secondary {
            border-radius: 12px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .alert {
            border-radius: 12px;
            border: none;
            margin-bottom: 20px;
        }

        .link-primary {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .link-primary:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #6c757d;
            cursor: pointer;
            z-index: 10;
        }

        .form-floating {
            position: relative;
            margin-bottom: 1rem;
        }

        .loading-spinner {
            display: none;
        }

        .btn.loading .loading-spinner {
            display: inline-block;
        }

        .btn.loading .btn-text {
            display: none;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .left-panel {
                min-height: 200px;
            }

            .left-content {
                padding: 20px;
            }

            .logo-icon {
                font-size: 2.5rem;
                margin-bottom: 10px;
            }

            .auth-card {
                margin: 10px;
                border-radius: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="auth-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">

                    <!-- Loading overlay for form submissions -->
                    <div id="loading-overlay" class="d-none position-fixed top-0 start-0 w-100 h-100"
                        style="background: rgba(0,0,0,0.5); z-index: 9999;">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center text-white">
                                <div class="spinner-border mb-3" role="status">
                                    <span class="visually-hidden">Carregando...</span>
                                </div>
                                <p>Processando...</p>
                            </div>
                        </div>
                    </div>

                    <div class="card auth-card">
                        <div class="row g-0">
                            <!-- Left Panel - Branding -->
                            <div class="col-lg-5 d-none d-lg-block">
                                <div class="left-panel">
                                    <div class="left-content">
                                        <i class="bi bi-shield-check logo-icon"></i>
                                        <h1 class="h3 mb-3">Sistema de Inconsistências</h1>
                                        <p class="mb-4">
                                            Controle e monitoramento de dados para
                                            garantia da qualidade institucional.
                                        </p>

                                        <div class="d-flex justify-content-center gap-3 mb-4">
                                            <div class="text-center">
                                                <i class="bi bi-database d-block mb-1" style="font-size: 1.5rem;"></i>
                                                <small>Dados</small>
                                            </div>
                                            <div class="text-center">
                                                <i class="bi bi-graph-up d-block mb-1" style="font-size: 1.5rem;"></i>
                                                <small>Análise</small>
                                            </div>
                                            <div class="text-center">
                                                <i class="bi bi-check-circle d-block mb-1"
                                                    style="font-size: 1.5rem;"></i>
                                                <small>Qualidade</small>
                                            </div>
                                        </div>

                                        <h5 class="mb-2">Recursos do Sistema</h5>
                                        <ul class="list-unstyled text-start">
                                            <li><i class="bi bi-check2 me-2"></i> Detecção automática de inconsistências
                                            </li>
                                            <li><i class="bi bi-check2 me-2"></i> Relatórios em tempo real</li>
                                            <li><i class="bi bi-check2 me-2"></i> Interface responsiva e intuitiva</li>
                                            <li><i class="bi bi-check2 me-2"></i> Controle de acesso seguro</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Panel - Form Content -->
                            <div class="col-lg-7">
                                <div class="card-body p-4 p-lg-5">

                                    <!-- Mobile Header -->
                                    <div class="d-lg-none text-center mb-4">
                                        <i class="bi bi-shield-check text-primary" style="font-size: 3rem;"></i>
                                        <h3 class="mt-2 mb-0">Sistema de Inconsistências</h3>
                                        <p class="text-muted small">Controle e qualidade de dados</p>
                                    </div>

                                    @yield('content')

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="text-center mt-4">
                        <p class="text-white-50 mb-2">
                            <i class="bi bi-gear me-2"></i>
                            Sistema de Inconsistências v1.0
                        </p>
                        <p class="text-white-50 small mb-0">
                            Desenvolvido para controle de qualidade e integridade de dados
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Common JavaScript for Auth Pages -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function (alert) {
                setTimeout(function () {
                    if (alert && alert.classList.contains('show')) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                }, 5000);
            });

            // Form submission loading state
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function () {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.classList.add('loading');
                        submitBtn.disabled = true;

                        // Show loading overlay
                        const overlay = document.getElementById('loading-overlay');
                        if (overlay) {
                            overlay.classList.remove('d-none');
                        }
                    }
                });
            });

            // Password visibility toggle
            const passwordToggles = document.querySelectorAll('.password-toggle');
            passwordToggles.forEach(toggle => {
                toggle.addEventListener('click', function () {
                    const input = this.parentElement.querySelector('input');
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

            console.log('Layout de autenticação carregado com sucesso');
        });
    </script>

    @stack('scripts')

</body>

</html>