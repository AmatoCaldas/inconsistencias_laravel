/**
 * Configuração principal do Vue.js
 *
 * Este arquivo é o ponto de entrada principal do frontend Vue.js 3.
 * Configura a aplicação Vue, registra componentes e bibliotecas
 * necessárias para o funcionamento do sistema.
 *
 * Dependências:
 * - Vue.js 3: Framework reativo
 * - Bootstrap 5: Framework CSS
 * - Axios: Cliente HTTP (configurado via bootstrap.js)
 *
 * @author Sistema de Inconsistências
 * @version 1.0
 * @since 2025-08-06
 */

// === IMPORTAÇÕES ===

// Importa configurações do bootstrap (Axios, CSRF token, etc.)
import "./bootstrap";

// Importa Vue.js 3 e função para criar aplicação
import { createApp } from "vue";

// Importa componente principal de inconsistências
import InconsistenciasList from "./components/InconsistenciasList.vue";

// Importa estilos do Bootstrap 5
import "bootstrap/dist/css/bootstrap.min.css";

// Importa JavaScript do Bootstrap 5 (tooltips, modals, etc.)
import "bootstrap";

// === CONFIGURAÇÃO DA APLICAÇÃO VUE ===

/**
 * Cria instância da aplicação Vue.js
 *
 * Esta é a raiz da aplicação Vue que será montada no elemento
 * com ID 'app' no HTML.
 */
const app = createApp({
    name: "SistemaInconsistencias",

    /**
     * Dados globais da aplicação (se necessário)
     * Atualmente vazio pois cada componente gerencia seu próprio estado
     */
    data() {
        return {
            // Dados globais podem ser adicionados aqui no futuro
        };
    },

    /**
     * Métodos globais da aplicação (se necessário)
     */
    methods: {
        // Métodos globais podem ser adicionados aqui no futuro
    },

    /**
     * Hook executado quando a aplicação é montada
     */
    mounted() {
        console.log("Sistema de Inconsistências inicializado com Vue.js 3");
    },
});

// === REGISTRO DE COMPONENTES ===

/**
 * Registra o componente principal de listagem de inconsistências
 *
 * Este componente será disponibilizado globalmente como <inconsistencias-list>
 * e pode ser usado em qualquer template Blade ou Vue.
 */
app.component("inconsistencias-list", InconsistenciasList);

/**
 * Componentes futuros podem ser registrados aqui:
 *
 * app.component("inconsistencia-detalhes", InconsistenciaDetalhes);
 * app.component("estatisticas-painel", EstatisticasPainel);
 * app.component("usuario-perfil", UsuarioPerfil);
 */

// === CONFIGURAÇÕES GLOBAIS ===

/**
 * Configurações globais da aplicação Vue
 *
 * Estas configurações se aplicam a toda a aplicação
 * e seus componentes filhos.
 */
app.config.globalProperties.$appName = "Sistema de Inconsistências";
app.config.globalProperties.$appVersion = "1.0.0";

/**
 * Configuração de tratamento de erros global
 *
 * Captura erros não tratados nos componentes Vue
 * e os registra no console para debugging.
 */
app.config.errorHandler = (err, instance, info) => {
    console.error("Erro na aplicação Vue:", err);
    console.error("Componente:", instance);
    console.error("Informações:", info);

    // Em produção, enviar erros para serviço de monitoramento
    // ex: Sentry, LogRocket, etc.
};

/**
 * Configuração de aviso de performance (apenas desenvolvimento)
 *
 * Mostra avisos de performance no console durante desenvolvimento
 * para ajudar a identificar componentes que podem ser otimizados.
 */
if (import.meta.env.DEV) {
    app.config.performance = true;
}

// === MONTAGEM DA APLICAÇÃO ===

/**
 * Monta a aplicação Vue no elemento DOM
 *
 * Procura pelo elemento com ID 'app' e monta a aplicação Vue
 * nele. Este elemento deve existir no HTML da página.
 *
 * O elemento é definido em: resources/views/inconsistencias/index.blade.php
 */
app.mount("#app");

/**
 * Log de confirmação para debugging
 *
 * Confirma que a aplicação foi montada com sucesso
 * e está pronta para uso.
 */
console.log("Aplicação Vue.js montada com sucesso no elemento #app");
