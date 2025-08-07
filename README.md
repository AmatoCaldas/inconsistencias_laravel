# Sistema de Detecção de Inconsistências - API Ministério da Saúde

## 📋 Descrição do Projeto

Este sistema foi desenvolvido para integrar com a API do Ministério da Saúde (CTA) e detectar inconsistências nos dados de atendimento. O projeto utiliza Laravel no backend com Vue.js no frontend para criar um painel de visualização e correção de inconsistências.

## 🎯 Objetivos

-   **Integração com API Externa**: Consumir dados da API do Ministério da Saúde
-   **Detecção de Inconsistências**: Identificar problemas nos dados de atendimento
-   **Interface de Usuário**: Painel web para visualizar e gerenciar inconsistências
-   **Arquitetura Escalável**: Sistema preparado para crescimento futuro

## 🏗️ Arquitetura do Sistema

### Backend (Laravel 12)

-   **Models**: `RegistroAtendimentoApi`, `Inconsistencia`, `User`
-   **Services**: `MinisterioApiService` para integração com API externa
-   **Controllers**: `InconsistenciaController` para API REST
-   **Database**: SQLite para desenvolvimento, configurável para PostgreSQL/MySQL

### Frontend (Vue.js 3)

-   **Componentes**: Interface reativa para visualização de dados
-   **Axios**: Cliente HTTP para comunicação com backend
-   **Bootstrap 5**: Framework CSS para interface moderna

## 🤖 Uso de Inteligência Artificial

### Ferramentas de IA Utilizadas

Durante o desenvolvimento deste projeto, foram utilizadas as seguintes ferramentas de IA para auxiliar na codificação e documentação:

#### GitHub Copilot

-   **Uso**: Assistência na escrita de código PHP/Laravel e JavaScript/Vue.js
-   **Benefícios**: Aceleração do desenvolvimento, sugestões de padrões de código, autocompletar inteligente
-   **Aplicação**: Geração de métodos, validações, e estruturas de dados

#### ChatGPT/Claude

-   **Uso**: Consultas sobre melhores práticas, debugging e arquitetura
-   **Benefícios**: Esclarecimento de conceitos, sugestões de otimização, resolução de problemas
-   **Aplicação**: Planejamento da estrutura do projeto, revisão de código

### Impacto no Desenvolvimento

#### Qualidade do Código

-   ✅ Sugestões de **boas práticas** automaticamente
-   🔧 **Refatoração assistida** para código mais limpo
-   📖 **Documentação** mais completa e padronizada

### Considerações Éticas

-   **Transparência**: Todo código gerado por IA foi revisado e adaptado
-   **Aprendizado**: IA utilizada como ferramenta de auxílio, não substituição do conhecimento
-   **Originalidade**: Lógica de negócio e arquitetura desenvolvidas de forma independente
-   **Responsabilidade**: Desenvolvedor mantém responsabilidade total pelo código final

### Limitações Identificadas

-   IA não compreende contexto específico do domínio (saúde pública)
-   Necessidade de validação manual de todas as sugestões
-   Algumas soluções genéricas precisaram ser adaptadas ao projeto

### Recomendações para Projetos Futuros

1. **Use IA como assistente**, não como desenvolvedor principal
2. **Sempre revise e teste** código gerado por IA
3. **Mantenha conhecimento técnico** atualizado independente da IA
4. **Documente o uso** de ferramentas de IA para transparência acadêmica

## 🚀 Funcionalidades

### ✅ Implementadas

-   [x] Integração com API do Ministério da Saúde
-   [x] Armazenamento de dados de atendimento
-   [x] Sistema de detecção de inconsistências
-   [x] API REST para frontend
-   [x] Interface web responsiva
-   [x] Paginação de resultados

### 🔄 Em Desenvolvimento

-   [ ] Sistema de autenticação completo
-   [ ] Relatórios detalhados
-   [ ] Notificações automáticas
-   [ ] Correção automática de inconsistências

## 🛠️ Tecnologias Utilizadas

-   **PHP 8.2+**
-   **Laravel 12.0**
-   **Vue.js 3**
-   **SQLite** (desenvolvimento)
-   **Bootstrap 5**
-   **Vite** (build tool)
-   **Axios** (HTTP client)

## ⚙️ Instalação e Configuração

### Pré-requisitos

-   PHP 8.2 ou superior
-   Composer
-   Node.js 18+ e NPM
-   SQLite (incluído no PHP)

### Passos de Instalação

1. **Clone o repositório**

    ```bash
    git clone https://github.com/AmatoCaldas/inconsistencias_laravel
    cd inconsistencias_laravel
    ```

2. **Instale dependências PHP**

    ```bash
    composer install
    ```

3. **Instale dependências JavaScript**

    ```bash
    npm install
    ```

4. **Configure o ambiente**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5. **Configure o banco de dados**

    ```bash
    touch database/database.sqlite
    php artisan migrate
    ```

6. **Compile os assets**

    ```bash
    npm run dev
    ```

7. **Inicie o servidor**
    ```bash
    php artisan serve
    ```

### Configuração da API

Para conectar com a API do Ministério da Saúde, adicione no arquivo `.env`:

```env
# API do Ministério da Saúde
MINISTERIO_API_KEY=sua_chave_aqui
```

**⚠️ IMPORTANTE**: Para fins de demonstração/trabalho acadêmico, a chave de API foi removida por questões de segurança.

## 📂 Estrutura do Projeto

```
app/
├── Http/Controllers/Api/
│   └── InconsistenciaController.php    # Controller da API REST
├── Models/
│   ├── Inconsistencia.php              # Model para inconsistências
│   ├── RegistroAtendimentoApi.php      # Model para dados da API
│   └── User.php                        # Model de usuário
└── Services/
    └── MinisterioApiService.php        # Serviço de integração com API

database/
├── migrations/
│   └── 2025_06_17_*_create_registro_atendimento_apis_table.php
└── database.sqlite                     # Banco de dados SQLite

resources/
├── js/
│   ├── components/
│   │   └── InconsistenciasList.vue     # Componente principal do frontend
│   └── app.js                          # Configuração do Vue
└── views/
    └── inconsistencias/
        └── index.blade.php             # View principal

routes/
├── api.php                             # Rotas da API
└── web.php                             # Rotas web
```

## 🔌 Endpoints da API

### GET `/api/inconsistencias`

Retorna lista paginada de inconsistências

**Parâmetros de Query:**

-   `page`: Página atual (padrão: 1)
-   `per_page`: Itens por página (padrão: 10)

**Resposta:**

```json
{
    "data": [
        {
            "id": 1,
            "paciente_id": "12345",
            "nome_paciente": "João Silva",
            "detalhes": ["Campo CPF inválido"],
            "url_correcao": "https://sistema.gov.br/correcao/12345",
            "status": "pendente",
            "detectada_em": "06/08/2025 14:30"
        }
    ],
    "meta": {
        "current_page": 1,
        "last_page": 1,
        "total": 1
    }
}
```

## 📊 Modelos de Dados

### RegistroAtendimentoApi

Armazena dados completos de atendimento da API do Ministério:

-   Informações do paciente (nome, CPF, dados demográficos)
-   Dados do atendimento (profissional, unidade, data)
-   Informações clínicas (testes, diagnósticos, tratamentos)
-   Campos JSON para dados complexos (motivos, sintomas, etc.)

### Inconsistencia

Registra problemas encontrados nos dados:

-   Tipo e descrição da inconsistência
-   Campo afetado e valores (atual vs esperado)
-   Status de correção
-   URL para correção no sistema origem

## 🎨 Interface do Usuário

A interface web apresenta:

-   **Dashboard principal** com lista de inconsistências
-   **Tabela responsiva** com detalhes dos problemas
-   **Paginação** para grandes volumes de dados
-   **Links diretos** para correção nos sistemas origem
-   **Design moderno** com Bootstrap 5

## 🔒 Segurança

### Medidas Implementadas

-   Chaves de API armazenadas em variáveis de ambiente
-   Validação de dados de entrada
-   Sanitização de outputs
-   Timeouts em requisições HTTP

### Para Produção

-   [ ] Autenticação JWT/Sanctum
-   [ ] Rate limiting
-   [ ] Logs de auditoria
-   [ ] Criptografia de dados sensíveis

## 📈 Performance

-   **Cache de consultas** com Eloquent
-   **Paginação eficiente** para grandes datasets
-   **Lazy loading** de relacionamentos
-   **Otimização de assets** com Vite

## 🧪 Testes

Para executar os testes:

```bash
php artisan test
```

## 📝 Considerações para Trabalho Acadêmico

Este projeto foi desenvolvido como demonstração de:

1. **Integração com APIs externas** usando Laravel HTTP Client
2. **Arquitetura MVC** bem estruturada
3. **Frontend reativo** com Vue.js
4. **Boas práticas** de desenvolvimento
5. **Documentação completa** do código

### Pontos de Aprendizado

-   Consumo de APIs RESTful
-   Gerenciamento de estado no frontend
-   Relacionamentos de banco de dados
-   Padrões de design em PHP/Laravel
-   Interface de usuário moderna

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo `LICENSE` para mais detalhes.

## 📞 Contato

Para dúvidas sobre o projeto:

-   **Email**: [joao.amato015@gmail.com]

---

**Nota**: Este projeto foi desenvolvido para fins de pesquisa pela Fiocruz. As chaves de API foram removidas por questões de segurança e compliance.
