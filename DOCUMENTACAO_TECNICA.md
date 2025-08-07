# Documentação Técnica - Sistema de Inconsistências

## 📊 Visão Geral Técnica

Este documento detalha os aspectos técnicos do Sistema de Detecção de Inconsistências, desenvolvido para integrar com a API do Ministério da Saúde e identificar problemas nos dados de atendimento.

## 🏗️ Arquitetura Detalhada

### Padrão MVC (Model-View-Controller)

```
┌─────────────────────────────────────────────────────────────┐
│                        FRONTEND (Vue.js)                    │
├─────────────────────────────────────────────────────────────┤
│                        API REST (Laravel)                   │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────┐ │
│  │ Controllers │  │  Services   │  │       Models        │ │
│  │             │  │             │  │                     │ │
│  │ Inconsist.  │◄─┤ Ministerio  │◄─┤ RegistroAtendimento │ │
│  │ Controller  │  │ ApiService  │  │ Inconsistencia      │ │
│  └─────────────┘  └─────────────┘  └─────────────────────┘ │
├─────────────────────────────────────────────────────────────┤
│                     DATABASE (SQLite)                       │
│  ┌──────────────────┐  ┌─────────────────────────────────┐ │
│  │ inconsistencias  │  │ registro_atendimento_apis       │ │
│  └──────────────────┘  └─────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────┘
```

### Fluxo de Dados

1. **API Externa → MinisterioApiService**

    - Requisição HTTP com autenticação
    - Parsing de resposta JSON/String customizada
    - Normalização de dados

2. **MinisterioApiService → Models**

    - Validação e sanitização
    - Conversão de tipos (JSON, datas)
    - Persistência no banco

3. **Models → Controllers**

    - Queries otimizadas com Eloquent
    - Relacionamentos eager loading
    - Paginação de resultados

4. **Controllers → Frontend**
    - Serialização JSON padronizada
    - Metadados de paginação
    - Tratamento de erros

## 📁 Estrutura de Arquivos Detalhada

```
app/
├── Http/
│   └── Controllers/
│       └── Api/
│           └── InconsistenciaController.php    # REST API endpoint
├── Models/
│   ├── Inconsistencia.php                      # Model de inconsistências
│   ├── RegistroAtendimentoApi.php              # Model de dados da API
│   └── User.php                                # Model de usuário (padrão)
├── Services/
│   └── MinisterioApiService.php                # Integração com API externa
└── Providers/
    └── AppServiceProvider.php                  # Service container

database/
├── migrations/
│   ├── 2025_06_17_*_create_registro_atendimento_apis_table.php
│   └── 2025_08_06_*_create_inconsistencias_table.php
└── database.sqlite                             # Banco SQLite

resources/
├── js/
│   ├── app.js                                  # Bootstrap Vue
│   ├── bootstrap.js                            # HTTP client config
│   └── components/
│       └── InconsistenciasList.vue             # Componente principal
├── css/
│   └── app.css                                 # Estilos customizados
└── views/
    ├── welcome.blade.php                       # Landing page
    └── inconsistencias/
        └── index.blade.php                     # SPA container

routes/
├── web.php                                     # Rotas web
└── api.php                                     # Rotas API REST

config/
├── app.php                                     # Configurações gerais
├── database.php                                # Configurações de BD
└── services.php                                # Serviços externos
```

## 🔗 Relacionamentos de Banco

### Tabela: `registro_atendimento_apis`

```sql
CREATE TABLE registro_atendimento_apis (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    co_atendimento BIGINT UNIQUE,              -- ID único da API
    unidade VARCHAR(255),                       -- Unidade de atendimento
    dt_atendimento DATE,                        -- Data do atendimento
    no_civil VARCHAR(255),                      -- Nome civil
    no_social VARCHAR(255),                     -- Nome social
    cpf VARCHAR(11),                            -- CPF (campo sensível)
    -- ... outros campos demográficos
    motivos_procura JSON,                       -- Array de motivos
    sintoma_ist JSON,                           -- Array de sintomas
    -- ... outros campos JSON
    api_last_updated_at TIMESTAMP,             -- Controle de sync
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Tabela: `inconsistencias`

```sql
CREATE TABLE inconsistencias (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    registro_atendimento_api_id BIGINT,         -- FK
    tipo_inconsistencia VARCHAR(50),            -- Categoria
    campo_afetado VARCHAR(100),                 -- Campo problemático
    valor_atual TEXT,                           -- Valor encontrado
    valor_esperado TEXT,                        -- Valor correto
    descricao TEXT,                             -- Descrição detalhada
    url_correcao VARCHAR(500),                  -- URL de correção
    status ENUM('pendente','corrigida','ignorada'),
    detectada_em TIMESTAMP,                     -- Data de detecção
    corrigida_em TIMESTAMP NULL,                -- Data de correção
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    FOREIGN KEY (registro_atendimento_api_id)
        REFERENCES registro_atendimento_apis(id)
        ON DELETE CASCADE
);
```

## 🔌 API Endpoints

### GET `/api/inconsistencias`

**Descrição**: Lista paginada de inconsistências

**Parâmetros Query**:

-   `page` (int): Página atual (padrão: 1)
-   `per_page` (int): Itens por página (padrão: 10, máx: 100)

**Resposta de Sucesso (200)**:

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "paciente_id": "12345",
            "nome_paciente": "João Silva",
            "unidade": "UBS Centro",
            "detalhes": [
                "Campo CPF com formato inválido (Campo: cpf)",
                "Valor atual: 123.456.789-00 | Esperado: 12345678900"
            ],
            "url_correcao": "https://sistema.gov.br/correcao/12345",
            "status": "pendente",
            "tipo_inconsistencia": "formato_invalido",
            "campo_afetado": "cpf",
            "detectada_em": "06/08/2025 14:30",
            "corrigida_em": null
        }
    ],
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 3,
        "path": "/api/inconsistencias",
        "per_page": 10,
        "to": 10,
        "total": 25,
        "has_more_pages": true,
        "next_page_url": "/api/inconsistencias?page=2",
        "prev_page_url": null
    },
    "message": "Inconsistências recuperadas com sucesso"
}
```

**Resposta de Erro (500)**:

```json
{
    "success": false,
    "message": "Erro interno do servidor ao recuperar inconsistências",
    "error": "Detalhes do erro (apenas em ambiente local)"
}
```

## 🔧 Configurações de Ambiente

### Arquivo `.env` (Exemplo)

```bash
# === APLICAÇÃO ===
APP_NAME="Sistema Inconsistências"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# === BANCO DE DADOS ===
DB_CONNECTION=sqlite
# Para PostgreSQL/MySQL:
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=inconsistencias_db
# DB_USERNAME=usuario
# DB_PASSWORD=senha

# === API MINISTÉRIO ===
MINISTERIO_API_KEY=SUA_CHAVE_AQUI
MINISTERIO_API_BASE_URL=https://cta.aids.gov.br/api/atendimento

# === CACHE E SESSÃO ===
CACHE_STORE=database
SESSION_DRIVER=database
QUEUE_CONNECTION=database
```

## 🛠️ Comandos de Desenvolvimento

### Instalação Inicial

```bash
# Instalar dependências PHP
composer install

# Instalar dependências Node.js
npm install

# Configurar ambiente
cp .env.example .env
php artisan key:generate

# Configurar banco de dados
touch database/database.sqlite
php artisan migrate

# Compilar assets
npm run dev
```

### Comandos de Desenvolvimento

```bash
# Servidor de desenvolvimento
php artisan serve

# Watch de assets (desenvolvimento)
npm run dev

# Build de produção
npm run build

# Executar testes
php artisan test

# Limpar caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Comandos de Banco de Dados

```bash
# Executar migrações
php artisan migrate

# Rollback de migrações
php artisan migrate:rollback

# Reset completo do banco
php artisan migrate:fresh

# Executar seeders
php artisan db:seed
```

## 🔒 Segurança

### Medidas Implementadas

1. **Autenticação de API**

    - Chave API armazenada em variável de ambiente
    - Headers de autenticação obrigatórios

2. **Validação de Dados**

    - Mass assignment protection nos models
    - Casting automático de tipos
    - Sanitização de inputs

3. **Proteção de Dados Sensíveis**

    - CPF e dados pessoais identificados
    - Campos sensíveis documentados
    - Logs sem dados pessoais

4. **Queries Seguras**
    - Eloquent ORM (proteção contra SQL injection)
    - Eager loading para evitar N+1 queries
    - Paginação limitada

### Recomendações para Produção

1. **Infraestrutura**

    - HTTPS obrigatório
    - Rate limiting implementado
    - Logs centralizados

2. **Banco de Dados**

    - PostgreSQL ou MySQL em cluster
    - Backups automáticos
    - Índices otimizados

3. **Monitoramento**
    - APM (Application Performance Monitoring)
    - Logs de auditoria
    - Alertas de erro

## 📊 Performance

### Otimizações Implementadas

1. **Database**

    - Índices nas colunas de busca frequente
    - Relacionamentos com eager loading
    - Paginação eficiente

2. **Frontend**

    - Lazy loading de componentes
    - Bundling otimizado com Vite
    - Cache de assets

3. **API**
    - Serialização otimizada
    - Timeout configurável
    - Compressão de resposta

### Métricas Esperadas

-   **Tempo de resposta API**: < 200ms
-   **Carregamento inicial**: < 2s
-   **Consumo de memória**: < 128MB (PHP)
-   **Throughput**: > 100 req/s

## 🧪 Testes

### Estrutura de Testes

```
tests/
├── Feature/                    # Testes de integração
│   ├── Api/
│   │   └── InconsistenciaControllerTest.php
│   └── Services/
│       └── MinisterioApiServiceTest.php
├── Unit/                       # Testes unitários
│   ├── Models/
│   │   ├── InconsistenciaTest.php
│   │   └── RegistroAtendimentoApiTest.php
└── TestCase.php               # Base para testes
```

### Executar Testes

```bash
# Todos os testes
php artisan test

# Testes específicos
php artisan test --filter=InconsistenciaController

# Com cobertura
php artisan test --coverage
```

## 📈 Monitoramento e Logs

### Logs Implementados

1. **Aplicação** (`storage/logs/laravel.log`)

    - Erros de API
    - Falhas de integração
    - Performance crítica

2. **API Externa**

    - Requests e responses
    - Timeouts e falhas
    - Rate limiting

3. **Banco de Dados**
    - Queries lentas (> 100ms)
    - Deadlocks
    - Migrations

### Métricas Importantes

-   Taxa de sucesso da API externa
-   Tempo médio de resposta
-   Número de inconsistências por dia
-   Taxa de correção de inconsistências

---

## 📞 Suporte Técnico

Para questões técnicas específicas:

-   **Logs**: Verificar `storage/logs/laravel.log`
-   **Debug**: Definir `APP_DEBUG=true` no `.env`
-   **Database**: Usar `php artisan tinker` para consultas

**Nota**: Esta documentação reflete o estado atual do sistema e deve ser atualizada conforme novas funcionalidades são implementadas.
