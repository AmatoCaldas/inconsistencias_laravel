# 🚀 Guia de Instalação e Execução - Sistema de Inconsistências

## 📋 Pré-requisitos

Antes de executar o projeto, certifique-se de ter instalado:

-   **PHP 8.2+** com extensões: `sqlite3`, `mbstring`, `openssl`, `curl`
-   **Composer** (gerenciador de dependências PHP)
-   **Node.js 18+** e **NPM** (para o frontend Vue.js)
-   **Git** (para clonar o repositório)

### Verificar Instalações

```bash
php --version          # Deve ser 8.2+
composer --version     # Última versão
node --version         # Deve ser 18+
npm --version          # Última versão
```

## 🔧 Instalação Passo a Passo

### 1. Clonar o Repositório

```bash
git clone [URL_DO_REPOSITORIO]
cd inconsistencias_laravel
```

### 2. Instalar Dependências PHP

```bash
composer install
```

### 3. Instalar Dependências JavaScript

```bash
npm install
```

### 4. Configurar Ambiente

```bash
# Copiar arquivo de configuração
cp .env.example .env

# Gerar chave da aplicação
php artisan key:generate
```

### 5. Configurar Banco de Dados

```bash
# Criar arquivo do banco SQLite
touch database/database.sqlite

# Executar migrações
php artisan migrate
```

### 6. Compilar Assets do Frontend

```bash
# Para desenvolvimento (com watch)
npm run dev

# OU para produção (build único)
npm run build
```

### 7. Executar o Servidor

```bash
php artisan serve
```

O sistema estará disponível em: **http://localhost:8000**

## 🌐 Acessando o Sistema

### Interface Principal

-   **URL**: http://localhost:8000/inconsistencias-painel
-   **Descrição**: Painel principal com listagem de inconsistências

### API REST

-   **URL**: http://localhost:8000/api/inconsistencias
-   **Formato**: JSON
-   **Paginação**: Suportada via parâmetros de query

## 📊 Populando Dados de Teste

Como o sistema integra com uma API externa (que requer chave válida), você pode criar dados de teste manualmente:

### Usando Tinker (Recomendado)

```bash
php artisan tinker
```

Dentro do Tinker, execute:

```php
// Criar registro de atendimento de exemplo
$registro = App\Models\RegistroAtendimentoApi::create([
    'co_atendimento' => 12345,
    'unidade' => 'UBS Centro',
    'dt_atendimento' => '2025-08-06',
    'no_profissional_atendimento' => 'Dr. João Silva',
    'no_civil' => 'Maria Santos',
    'cpf' => '12345678901',
    'dt_nascimento' => '1980-05-15',
    'genero' => 'Feminino',
    'raca' => 'Parda',
    'api_last_updated_at' => now()
]);

// Criar inconsistência de exemplo
App\Models\Inconsistencia::create([
    'registro_atendimento_api_id' => $registro->id,
    'tipo_inconsistencia' => 'formato_invalido',
    'campo_afetado' => 'cpf',
    'valor_atual' => '123.456.789-00',
    'valor_esperado' => '12345678900',
    'descricao' => 'CPF informado contém caracteres especiais, mas deveria conter apenas números',
    'url_correcao' => 'https://sistema.exemplo.gov.br/correcao/12345',
    'status' => 'pendente',
    'detectada_em' => now()
]);

// Sair do Tinker
exit
```

### Usando Seeder (Opcional)

Se preferir, você pode criar um seeder:

```bash
php artisan make:seeder InconsistenciasSeeder
```

## 🔍 Verificando a Instalação

### 1. Teste da API

```bash
curl http://localhost:8000/api/inconsistencias
```

Deve retornar JSON com estrutura:

```json
{
    "success": true,
    "data": [...],
    "meta": {...}
}
```

### 2. Teste do Frontend

Acesse: http://localhost:8000/inconsistencias-painel

Deve exibir:

-   ✅ Painel carregado sem erros
-   ✅ Tabela de inconsistências (mesmo que vazia)
-   ✅ Paginação funcionando
-   ✅ Design responsivo

### 3. Verificar Logs

```bash
tail -f storage/logs/laravel.log
```

## ⚙️ Configurações Opcionais

### API do Ministério da Saúde

Para testar a integração real (requer chave válida):

```bash
# Editar .env
MINISTERIO_API_KEY=sua_chave_aqui
MINISTERIO_API_BASE_URL=https://cta.aids.gov.br/api/atendimento
```

### Banco de Dados Alternativo

Para usar MySQL/PostgreSQL ao invés de SQLite:

```bash
# Editar .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inconsistencias_db
DB_USERNAME=usuario
DB_PASSWORD=senha
```

## 🛠️ Comandos Úteis para Desenvolvimento

### Laravel

```bash
# Limpar caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Verificar rotas
php artisan route:list

# Executar testes
php artisan test

# Acessar console interativo
php artisan tinker
```

### Frontend

```bash
# Rebuild completo dos assets
npm run build

# Watch mode para desenvolvimento
npm run dev

# Verificar dependências
npm list
```

### Banco de Dados

```bash
# Reset completo
php artisan migrate:fresh

# Status das migrações
php artisan migrate:status

# Rollback última migração
php artisan migrate:rollback
```

## 🐛 Solução de Problemas Comuns

### Erro: "Key not found"

```bash
php artisan key:generate
```

### Erro: "Database not found"

```bash
touch database/database.sqlite
php artisan migrate
```

### Erro: "Node modules missing"

```bash
npm install
npm run dev
```

### Erro: "Permission denied" (Linux/Mac)

```bash
chmod -R 775 storage bootstrap/cache
```

### Assets não carregam

```bash
npm run build
php artisan config:clear
```

### API retorna erro 500

```bash
# Verificar logs
tail -f storage/logs/laravel.log

# Verificar configurações
php artisan config:cache
```

## 📱 Testando Responsividade

O sistema foi desenvolvido mobile-first. Teste em:

-   **Desktop**: > 1200px
-   **Tablet**: 768px - 1199px
-   **Mobile**: < 768px

## 🔧 Ambiente de Produção

Para deploy em produção:

```bash
# Otimizações
composer install --optimize-autoloader --no-dev
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Configurações
APP_ENV=production
APP_DEBUG=false
```

## 📞 Suporte

Em caso de problemas:

1. **Verificar logs**: `storage/logs/laravel.log`
2. **Modo debug**: Definir `APP_DEBUG=true` no `.env`
3. **Limpar caches**: Executar comandos de limpeza acima
4. **Dependências**: Verificar versões do PHP, Node.js, etc.

## ✅ Checklist de Verificação

-   [ ] PHP 8.2+ instalado
-   [ ] Composer instalado
-   [ ] Node.js 18+ instalado
-   [ ] Banco SQLite criado
-   [ ] Migrações executadas
-   [ ] Assets compilados
-   [ ] Servidor rodando
-   [ ] API respondendo
-   [ ] Frontend carregando
-   [ ] Dados de teste criados

---

**Tempo estimado de instalação**: 10-15 minutos
**Dificuldade**: Básica (seguindo os passos)

> 💡 **Dica**: Mantenha o terminal aberto com `npm run dev` durante o desenvolvimento para recompilação automática dos assets.
