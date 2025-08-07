<template>
  <!-- Container principal com layout centralizado e responsivo -->
  <div class="d-flex flex-column min-vh-100 justify-content-center align-items-center py-4">
    
    <!-- Card principal do painel -->
    <div class="card shadow-lg mb-4 border-0 rounded-4 custom-card-width">
      
      <!-- Cabeçalho do painel -->
      <div class="card-header bg-gradient-primary text-white py-4 px-4 rounded-top-4 d-flex align-items-center justify-content-center">
        <h3 class="mb-0 text-center fw-bolder text-uppercase lh-sm">
          <i class="bi bi-robot me-3 icon-rotate"></i>Painel de Inconsistências
        </h3>
      </div>
      
      <!-- Corpo do painel -->
      <div class="card-body p-5">
        
        <!-- Descrição do sistema -->
        <p class="lead text-center text-muted mb-5 fw-light">
          Identifique e resolva rapidamente os desvios de dados para garantir a integridade das informações do paciente.
        </p>

        <!-- Estado de carregamento -->
        <div v-if="loading" class="text-center py-5">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Carregando inconsistências...</span>
          </div>
          <p class="mt-3 text-muted">Carregando inconsistências...</p>
        </div>

        <!-- Tabela de inconsistências (quando há dados) -->
        <div v-else-if="inconsistencias.length > 0" class="table-responsive">
          <table class="table table-hover table-striped align-middle rounded-3 overflow-hidden">
            
            <!-- Cabeçalho da tabela -->
            <thead class="bg-light text-muted text-uppercase fw-semibold border-bottom border-light">
              <tr>
                <th scope="col" class="py-3 px-3">ID Paciente</th>
                <th scope="col" class="py-3 px-3">Nome do Paciente</th>
                <th scope="col" class="py-3 px-3">Detalhes da Inconsistência</th>
                <th scope="col" class="py-3 px-3 text-center">Ação</th>
              </tr>
            </thead>
            
            <!-- Corpo da tabela -->
            <tbody>
              <tr v-for="inconsistencia in inconsistencias" :key="inconsistencia.id">
                
                <!-- ID do paciente/atendimento -->
                <td class="px-3 text-nowrap">{{ inconsistencia.paciente_id }}</td>
                
                <!-- Nome do paciente -->
                <td class="px-3 text-nowrap fw-medium">{{ inconsistencia.nome_paciente }}</td>
                
                <!-- Detalhes da inconsistência com badges informativos -->
                <td class="px-3">
                  <template v-if="inconsistencia.detalhes && inconsistencia.detalhes.length > 0">
                    <span v-for="(desc, i) in inconsistencia.detalhes" :key="i"
                          class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill me-1 mb-1 fw-normal"
                          data-bs-toggle="tooltip" data-bs-placement="top" :title="desc">
                      {{ desc.length > 30 ? desc.substring(0, 27) + '...' : desc }}
                    </span>
                  </template>
                  <template v-else>
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fw-normal">
                      <i class="bi bi-check-circle-fill me-1"></i>Dados Consistentes
                    </span>
                  </template>
                </td>
                
                <!-- Botão de ação para correção -->
                <td class="text-center px-3">
                  <a :href="inconsistencia.url_correcao" target="_blank"
                     class="btn btn-sm btn-outline-primary shadow-sm rounded-pill px-4"
                     data-bs-toggle="tooltip" data-bs-placement="top" title="Abrir sistema de correção">
                    <i class="bi bi-pencil-square me-1"></i>Corrigir
                  </a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- Estado vazio (nenhuma inconsistência encontrada) -->
        <div v-else class="alert alert-success text-center py-5 rounded-4 shadow-sm" role="alert">
          <h4 class="alert-heading text-success mb-3">
            <i class="bi bi-lightbulb-fill me-2 fs-3"></i>Situação Impecável!
          </h4>
          <p class="mb-0 fw-light fs-5">
            Não foram encontradas inconsistências de dados neste momento. Otimização em dia!
          </p>
        </div>
        
        <!-- Navegação de paginação -->
        <nav v-if="pagination.last_page > 1 && !loading" aria-label="Paginação de inconsistências" class="mt-4">
          <ul class="pagination justify-content-center">
            
            <!-- Botão Anterior -->
            <li class="page-item" :class="{ 'disabled': pagination.current_page === 1 }">
              <a class="page-link" href="#" @click.prevent="fetchInconsistencias(pagination.current_page - 1)">
                Anterior
              </a>
            </li>
            
            <!-- Números das páginas -->
            <li class="page-item" v-for="page in pagination.last_page" :key="page" 
                :class="{ 'active': page === pagination.current_page }">
              <a class="page-link" href="#" @click.prevent="fetchInconsistencias(page)">{{ page }}</a>
            </li>
            
            <!-- Botão Próxima -->
            <li class="page-item" :class="{ 'disabled': pagination.current_page === pagination.last_page }">
              <a class="page-link" href="#" @click.prevent="fetchInconsistencias(pagination.current_page + 1)">
                Próxima
              </a>
            </li>
          </ul>
        </nav>
      </div>
      
      <!-- Rodapé do painel -->
      <div class="card-footer bg-light border-top border-light text-muted text-center py-3 rounded-bottom-4">
        <small class="fw-light">
          Desenvolvido por <span class="text-primary fw-normal">Sistema de Inconsistências</span> &copy; 2025.
        </small>
      </div>
    </div>
  </div>
</template>

<script>
/**
 * Componente Vue para listagem de inconsistências
 * 
 * Este componente é responsável por:
 * - Buscar dados da API Laravel de inconsistências
 * - Exibir os dados em formato tabular responsivo
 * - Gerenciar paginação de resultados
 * - Fornecer interface para navegação e correção
 * 
 * Estados:
 * - loading: Controla exibição de spinner durante carregamento
 * - inconsistencias: Array com dados das inconsistências
 * - pagination: Objeto com metadados de paginação
 * 
 * @author Sistema de Inconsistências
 * @version 1.0
 * @since 2025-08-06
 */
export default {
  name: 'InconsistenciasList',
  
  /**
   * Dados reativos do componente
   * 
   * @returns {Object} Estado inicial do componente
   */
  data() {
    return {
      // Array de inconsistências carregadas da API
      inconsistencias: [],
      
      // Estado de carregamento para exibir spinner
      loading: true,
      
      // Metadados de paginação vindos da API Laravel
      pagination: {
        current_page: 1,    // Página atual
        last_page: 1,       // Última página disponível
        from: 1,            // Primeiro item da página
        to: 1,              // Último item da página
        total: 0,           // Total de registros
        per_page: 10,       // Itens por página
        path: ''            // URL base para paginação
      }
    };
  },
  
  /**
   * Hook executado quando o componente é montado no DOM
   * 
   * Inicializa o carregamento dos dados e tooltips do Bootstrap
   */
  mounted() {
    console.log('Componente InconsistenciasList montado. Iniciando carregamento...');
    this.fetchInconsistencias(); // Carrega primeira página
    this.initTooltips();          // Inicializa tooltips
  },
  
  /**
   * Hook executado após cada atualização do componente
   * 
   * Reinicializa tooltips para novos elementos adicionados
   */
  updated() {
    this.initTooltips(); // Reinicializa tooltips após mudanças no DOM
  },
  
  /**
   * Métodos do componente
   */
  methods: {
    /**
     * Inicializa tooltips do Bootstrap 5
     * 
     * Remove tooltips existentes para evitar duplicatas e
     * inicializa novos tooltips para elementos com data-bs-toggle="tooltip"
     */
    initTooltips() {
      // Remove tooltips existentes para evitar duplicatas
      const existingTooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
      existingTooltips.forEach(tooltipEl => {
        const tooltipInstance = bootstrap.Tooltip.getInstance(tooltipEl);
        if (tooltipInstance) {
          tooltipInstance.dispose();
        }
      });

      // Inicializa novos tooltips
      const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
      const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => 
        new bootstrap.Tooltip(tooltipTriggerEl)
      );
    },
    
    /**
     * Busca inconsistências da API Laravel
     * 
     * Faz requisição HTTP para o endpoint de inconsistências
     * com paginação e atualiza o estado do componente.
     * 
     * @param {number} page - Número da página a ser carregada (padrão: 1)
     */
    async fetchInconsistencias(page = 1) {
      this.loading = true; // Ativa indicador de carregamento
      
      try {
        console.log(`Buscando inconsistências - Página ${page}...`);
        
        // Faz requisição HTTP para a API
        const response = await axios.get(`/api/inconsistencias?page=${page}&per_page=10`);
        
        // Verifica se a resposta foi bem-sucedida
        if (response.data && response.data.data) {
          this.inconsistencias = response.data.data; // Dados das inconsistências
          this.pagination = response.data.meta;      // Metadados de paginação
          
          console.log(`Carregadas ${this.inconsistencias.length} inconsistências da página ${page}`);
          console.log('Dados de paginação:', this.pagination);
        } else {
          console.warn('Resposta da API em formato inesperado:', response.data);
          this.inconsistencias = [];
        }
        
      } catch (error) {
        console.error('Erro ao buscar inconsistências da API:', error);
        
        // Em caso de erro, limpa os dados e mostra estado vazio
        this.inconsistencias = [];
        
        // Opcional: Mostrar toast de erro ou outra notificação
        // this.showErrorNotification('Erro ao carregar dados. Tente novamente.');
        
      } finally {
        this.loading = false; // Desativa indicador de carregamento
      }
    }
  }
};
</script>

<style scoped>
/* Variáveis CSS para cores personalizadas, se desejar */
:root {
  --primary-color: #007bff; /* Azul padrão do Bootstrap */
  --primary-dark-color: #0056b3;
  --secondary-bg-light: #f8f9fa; /* Light gray do Bootstrap */
}

/* Centralização do Conteúdo Principal */
.min-vh-100 {
  min-height: 100vh;
}

.custom-card-width {
  max-width: 1200px; /* Largura máxima para o card */
  width: 95%; /* Ocupa 95% da largura disponível */
}

/* Estilo do Cabeçalho */
.bg-gradient-primary {
  background: linear-gradient(to right, var(--primary-color), var(--primary-dark-color));
}

.card-header h3 {
  font-size: 2rem; /* Tamanho maior para o título */
  letter-spacing: 0.05rem; /* Pequeno espaçamento entre letras */
}

/* Animação para o Ícone no Título */
.icon-rotate {
  animation: rotateIcon 4s linear infinite;
}

@keyframes rotateIcon {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

/* Estilos da Tabela */
.table thead th {
  border-bottom: 2px solid var(--secondary-bg-light); /* Borda mais discreta */
}

.table tbody tr:last-child td {
  border-bottom: none;
}

.table-hover tbody tr:hover {
  background-color: rgba(0, 123, 255, 0.05); /* Um suave hover azul */
}

/* Estilo dos Badges */
.badge {
  font-size: 0.78em;
  padding: 0.5em 0.8em; /* Um pouco mais de padding */
  transition: all 0.2s ease-in-out; /* Transição suave para hover */
}

.badge.bg-danger-subtle:hover {
  transform: translateY(-2px); /* Pequeno efeito ao passar o mouse */
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

/* Estilo do Botão Corrigir */
.btn-outline-primary {
    --bs-btn-color: var(--primary-color);
    --bs-btn-border-color: var(--primary-color);
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: var(--primary-color);
    --bs-btn-hover-border-color: var(--primary-color);
    --bs-btn-active-color: #fff;
    --bs-btn-active-bg: var(--primary-dark-color);
    --bs-btn-active-border-color: var(--primary-dark-color);
    transition: all 0.2s ease-in-out;
}

.btn-outline-primary:hover {
  transform: translateY(-2px); /* Efeito de elevação ao passar o mouse */
  box-shadow: 0 4px 8px rgba(0, 123, 255, 0.2);
}

/* Estilo do Alerta de Sucesso */
.alert-success {
  background-color: #d1e7dd; /* Fundo mais suave */
  color: #0f5132; /* Cor de texto mais escura */
  border-color: #badbcc; /* Borda mais suave */
}

.alert-success .alert-heading {
  color: #0f5132;
}

/* Estilo do Rodapé */
.card-footer small {
  font-size: 0.85em;
}

/* Estilos de Paginação */
.page-item.active .page-link {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}
.page-item .page-link {
    color: var(--primary-color);
}
.page-item.disabled .page-link {
    color: #6c757d;
}


/* Media Queries para Responsividade (ajustes finos) */
@media (max-width: 768px) {
  .card-body {
    padding: 1.5rem !important; /* Menos padding em telas menores */
  }

  .card-header h3 {
    font-size: 1.5rem; /* Ajusta tamanho do título */
    flex-direction: column; /* Ícone e texto em colunas */
  }

  .card-header .bi {
    margin-bottom: 0.5rem; /* Espaçamento entre ícone e texto */
  }

  .table th, .table td {
    padding: 0.8rem !important;
  }
}
</style>