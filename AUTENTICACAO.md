# 🔐 Sistema de Autenticação - Documentação

## Visão Geral

O sistema de autenticação foi implementado de forma completa e segura, oferecendo tanto interfaces web quanto APIs REST para aplicações frontend. Utiliza Laravel Sanctum para geração de tokens e suporte a SPAs.

---

## 🌟 Características do Sistema

### ✅ Funcionalidades Implementadas

-   **Login e Registro Completos**: Interface web responsiva com validação em tempo real
-   **API REST**: Endpoints JSON com tokens Sanctum para SPAs e aplicações mobile
-   **Segurança Avançada**: Hash de senhas, proteção CSRF, validação robusta
-   **UX Moderna**: Design responsivo Bootstrap 5 com animações e feedback visual
-   **Auditoria**: Logs detalhados de todas as ações de autenticação
-   **Validação Frontend**: JavaScript em tempo real com medidor de força de senha

### 🔧 Componentes Criados

1. **Controller**: `app/Http/Controllers/Auth/AuthController.php`
2. **Middleware**: `app/Http/Middleware/AuthenticateUser.php`
3. **Views**: Login e Registro com layout responsivo
4. **JavaScript**: `resources/js/auth.js` com validação avançada
5. **Rotas**: Web e API configuradas

---

## 📁 Estrutura de Arquivos

```
app/
├── Http/
│   ├── Controllers/Auth/
│   │   └── AuthController.php          # Controller principal de autenticação
│   └── Middleware/
│       └── AuthenticateUser.php        # Middleware customizado
│
resources/
├── views/
│   ├── layouts/
│   │   └── auth.blade.php              # Layout base para páginas de auth
│   └── auth/
│       ├── login.blade.php             # Página de login
│       └── register.blade.php          # Página de registro
│
├── js/
│   └── auth.js                         # JavaScript para validação
│
routes/
├── web.php                             # Rotas web de autenticação
└── api.php                             # Rotas API de autenticação
```

---

## 🚀 Rotas Implementadas

### Rotas Web (HTML)

| Método | Rota         | Nome              | Descrição                    |
| ------ | ------------ | ----------------- | ---------------------------- |
| GET    | `/login`     | `login`           | Exibe formulário de login    |
| POST   | `/login`     | `login.submit`    | Processa login               |
| GET    | `/register`  | `register`        | Exibe formulário de registro |
| POST   | `/register`  | `register.submit` | Processa registro            |
| POST   | `/logout`    | `logout`          | Realiza logout               |
| GET    | `/dashboard` | `dashboard`       | Redireciona para painel      |

### Rotas API (JSON)

| Método | Rota                 | Nome           | Descrição                    |
| ------ | -------------------- | -------------- | ---------------------------- |
| POST   | `/api/auth/login`    | `api.login`    | Login via API com token      |
| POST   | `/api/auth/register` | `api.register` | Registro via API com token   |
| POST   | `/api/auth/logout`   | `api.logout`   | Logout via API               |
| GET    | `/api/user`          | `api.user`     | Dados do usuário autenticado |

---

## 🔑 Como Usar

### 1. **Login Web**

Acesse: `http://localhost/login`

```html
<!-- Formulário de Login -->
<form method="POST" action="/login">
    @csrf
    <input type="email" name="email" required />
    <input type="password" name="password" required />
    <button type="submit">Entrar</button>
</form>
```

### 2. **Login via API**

```javascript
// Requisição POST para /api/auth/login
const response = await fetch("/api/auth/login", {
    method: "POST",
    headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
            .content,
    },
    body: JSON.stringify({
        email: "usuario@example.com",
        password: "senha123",
    }),
});

const data = await response.json();
// Retorna: { success: true, user: {...}, token: "...", token_type: "Bearer" }
```

### 3. **Registro via API**

```javascript
// Requisição POST para /api/auth/register
const response = await fetch("/api/auth/register", {
    method: "POST",
    headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
            .content,
    },
    body: JSON.stringify({
        name: "Nome Completo",
        email: "usuario@example.com",
        password: "senha123",
        password_confirmation: "senha123",
    }),
});
```

### 4. **Usar Token nas Requisições**

```javascript
// Requisições autenticadas
const response = await fetch("/api/user", {
    headers: {
        Authorization: `Bearer ${token}`,
        Accept: "application/json",
    },
});
```

---

## 🎨 Interface do Usuário

### Design Responsivo

-   **Bootstrap 5**: Framework CSS moderno
-   **Gradiente Personalizado**: Visual atrativo e profissional
-   **Animações Suaves**: Transições e micro-interações
-   **Ícones Bootstrap**: Iconografia consistente

### Validação em Tempo Real

-   **Email**: Verificação de formato
-   **Senha**: Medidor de força em tempo real
-   **Confirmação**: Verificação de coincidência
-   **Termos**: Modal com aceite obrigatório

### Recursos Visuais

-   **Loading States**: Indicadores de progresso
-   **Password Toggle**: Mostrar/ocultar senha
-   **Alert Messages**: Feedback visual colorido
-   **Responsive Layout**: Mobile-first design

---

## 🔒 Segurança Implementada

### Proteções Ativas

1. **Hash de Senhas**: bcrypt com salt automático
2. **Proteção CSRF**: Tokens em todos os formulários
3. **Validação Dupla**: Frontend e backend
4. **Rate Limiting**: Controle de tentativas (configurável)
5. **Session Security**: Regeneração de tokens
6. **Sanitização**: Escape de dados de entrada

### Logs de Auditoria

```php
// Exemplo de log gerado
Log::info('Usuário logado com sucesso', [
    'user_id' => 1,
    'email' => 'usuario@example.com',
    'ip' => '192.168.1.100',
    'user_agent' => 'Mozilla/5.0...'
]);
```

---

## 🛠️ Configuração

### 1. **Middleware de Autenticação**

```php
// Aplicar middleware em rotas protegidas
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class);
});
```

### 2. **Configuração do Sanctum**

```php
// config/sanctum.php
'expiration' => 525600, // 1 ano em minutos
'middleware' => [
    'encrypt_cookies' => App\Http\Middleware\EncryptCookies::class,
    'verify_csrf_token' => App\Http\Middleware\VerifyCsrfToken::class,
],
```

### 3. **Variáveis de Ambiente**

```env
# Não há chaves específicas necessárias
# O sistema usa as configurações padrão do Laravel
SESSION_DRIVER=file
SESSION_LIFETIME=120
```

---

## 📊 Validações Implementadas

### Campos de Login

-   **Email**: Obrigatório, formato válido
-   **Senha**: Obrigatório, mínimo 6 caracteres

### Campos de Registro

-   **Nome**: Obrigatório, mínimo 2 caracteres
-   **Email**: Obrigatório, formato válido, único na base
-   **Senha**: Obrigatório, mínimo 8 caracteres, força média/forte
-   **Confirmação**: Obrigatório, deve coincidir com a senha
-   **Termos**: Obrigatório aceitar

### Medidor de Força da Senha

```javascript
// Critérios de avaliação
- Comprimento >= 8 caracteres (25 pontos)
- Letra minúscula (25 pontos)
- Letra maiúscula (25 pontos)
- Número (25 pontos)
- Caractere especial (10 pontos bônus)

// Classificação:
- 0-49: Fraca (vermelho)
- 50-74: Média (amarelo)
- 75-100: Forte (verde)
```

---

## 🧪 Testando o Sistema

### 1. **Teste Manual via Browser**

1. Acesse `/register` e crie uma conta
2. Faça logout e acesse `/login`
3. Entre com as credenciais criadas
4. Verifique o redirecionamento para `/inconsistencias-painel`

### 2. **Teste via API (Postman/Insomnia)**

```json
POST /api/auth/login
Content-Type: application/json

{
    "email": "teste@example.com",
    "password": "senha123"
}

// Resposta esperada:
{
    "success": true,
    "message": "Login realizado com sucesso",
    "user": {
        "id": 1,
        "name": "Nome do Usuário",
        "email": "teste@example.com"
    },
    "token": "1|abc123...",
    "token_type": "Bearer"
}
```

### 3. **Teste de Proteção de Rotas**

```bash
# Tente acessar rota protegida sem autenticação
curl -X GET http://localhost/dashboard
# Deve redirecionar para /login

# Com token válido
curl -X GET http://localhost/api/user \
     -H "Authorization: Bearer 1|abc123..."
# Deve retornar dados do usuário
```

---

## 🚀 Status Final

### ✅ Completamente Implementado

-   [x] Sistema de login web completo
-   [x] Sistema de registro web completo
-   [x] API REST com tokens Sanctum
-   [x] Validação frontend em tempo real
-   [x] Design responsivo Bootstrap 5
-   [x] Middleware de autenticação
-   [x] Logs de auditoria
-   [x] Proteção CSRF e segurança
-   [x] Interface intuitiva e moderna

### 🎯 Pronto para Uso

O sistema está **100% funcional** e pronto para uso em ambiente de desenvolvimento. Para produção, considere:

1. **SSL/HTTPS**: Obrigatório para tokens de API
2. **Rate Limiting**: Configurar limites específicos
3. **Backup**: Estratégia de backup da base de usuários
4. **Monitoramento**: Logs centralizados e alertas

### 📞 Suporte

O sistema foi desenvolvido seguindo as melhores práticas do Laravel e está documentado para facilitar manutenção e extensões futuras.

---

## 🔗 Links Úteis

-   **Laravel Authentication**: https://laravel.com/docs/authentication
-   **Laravel Sanctum**: https://laravel.com/docs/sanctum
-   **Bootstrap 5**: https://getbootstrap.com/docs/5.3/
-   **Bootstrap Icons**: https://icons.getbootstrap.com/

---

_Sistema implementado para trabalho acadêmico - Versão 1.0_
