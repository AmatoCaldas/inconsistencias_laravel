/**
 * Configuração específica para páginas de autenticação
 *
 * Este arquivo contém a configuração JavaScript específica
 * para as páginas de login e registro, incluindo validações
 * em tempo real e feedback visual.
 *
 * @author Sistema de Inconsistências
 * @version 1.0
 * @since 2025-08-06
 */

// === IMPORTAÇÕES ===
import "./bootstrap";
import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap";

// === CONFIGURAÇÕES GLOBAIS ===

/**
 * Configuração de gradiente customizado para páginas de auth
 */
document.addEventListener("DOMContentLoaded", function () {
    // Adiciona classe CSS customizada para o gradiente
    const style = document.createElement("style");
    style.textContent = `
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            transition: transform 0.2s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .card {
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    `;
    document.head.appendChild(style);
});

/**
 * Utilitários para validação de formulário
 */
class AuthValidator {
    /**
     * Valida formato de email
     * @param {string} email
     * @returns {boolean}
     */
    static isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    /**
     * Verifica força da senha
     * @param {string} password
     * @returns {Object}
     */
    static checkPasswordStrength(password) {
        let score = 0;
        let feedback = [];

        if (password.length >= 8) {
            score += 25;
        } else {
            feedback.push("Pelo menos 8 caracteres");
        }

        if (password.match(/[a-z]/)) {
            score += 25;
        } else {
            feedback.push("Letra minúscula");
        }

        if (password.match(/[A-Z]/)) {
            score += 25;
        } else {
            feedback.push("Letra maiúscula");
        }

        if (password.match(/[0-9]/)) {
            score += 25;
        } else {
            feedback.push("Número");
        }

        if (password.match(/[^a-zA-Z0-9]/)) {
            score += 10; // Bonus para caracteres especiais
        }

        let level = "weak";
        let color = "#dc3545";
        let text = "Senha fraca";

        if (score >= 75) {
            level = "strong";
            color = "#198754";
            text = "Senha forte";
        } else if (score >= 50) {
            level = "medium";
            color = "#ffc107";
            text = "Senha média";
        }

        return {
            score: Math.min(score, 100),
            level,
            color,
            text,
            feedback,
        };
    }

    /**
     * Valida nome completo
     * @param {string} name
     * @returns {boolean}
     */
    static isValidName(name) {
        return name.length >= 2 && name.trim().length >= 2;
    }
}

/**
 * Classe para feedback visual em tempo real
 */
class VisualFeedback {
    /**
     * Mostra mensagem de sucesso
     * @param {string} message
     * @param {number} duration
     */
    static showSuccess(message, duration = 5000) {
        this.showAlert(message, "success", duration);
    }

    /**
     * Mostra mensagem de erro
     * @param {string} message
     * @param {number} duration
     */
    static showError(message, duration = 5000) {
        this.showAlert(message, "danger", duration);
    }

    /**
     * Mostra mensagem de aviso
     * @param {string} message
     * @param {number} duration
     */
    static showWarning(message, duration = 5000) {
        this.showAlert(message, "warning", duration);
    }

    /**
     * Mostra alert Bootstrap
     * @param {string} message
     * @param {string} type
     * @param {number} duration
     */
    static showAlert(message, type, duration) {
        // Remove alertas existentes
        const existingAlerts = document.querySelectorAll(".dynamic-alert");
        existingAlerts.forEach((alert) => alert.remove());

        // Cria novo alerta
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show dynamic-alert" role="alert">
                <i class="bi bi-${this.getIconForType(
                    type
                )} me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;

        // Insere no início do primeiro card-body encontrado
        const cardBody = document.querySelector(".card-body");
        if (cardBody) {
            cardBody.insertAdjacentHTML("afterbegin", alertHtml);
        }

        // Remove automaticamente após o tempo especificado
        setTimeout(() => {
            const alert = document.querySelector(".dynamic-alert");
            if (alert) {
                alert.remove();
            }
        }, duration);
    }

    /**
     * Retorna ícone apropriado para o tipo de alerta
     * @param {string} type
     * @returns {string}
     */
    static getIconForType(type) {
        const icons = {
            success: "check-circle-fill",
            danger: "exclamation-circle-fill",
            warning: "exclamation-triangle-fill",
            info: "info-circle-fill",
        };
        return icons[type] || "info-circle-fill";
    }
}

/**
 * Animações e efeitos visuais
 */
class AnimationEffects {
    /**
     * Anima entrada de elementos
     */
    static initPageAnimations() {
        // Animação de fade-in para o card principal
        const card = document.querySelector(".card");
        if (card) {
            card.style.opacity = "0";
            card.style.transform = "translateY(30px)";
            card.style.transition = "opacity 0.6s ease, transform 0.6s ease";

            setTimeout(() => {
                card.style.opacity = "1";
                card.style.transform = "translateY(0)";
            }, 100);
        }

        // Animação para elementos da coluna esquerda
        const leftColumn = document.querySelector(".col-lg-7");
        if (leftColumn) {
            const elements = leftColumn.querySelectorAll("i, h1, p, h5");
            elements.forEach((element, index) => {
                element.style.opacity = "0";
                element.style.transform = "translateX(-30px)";
                element.style.transition =
                    "opacity 0.6s ease, transform 0.6s ease";

                setTimeout(() => {
                    element.style.opacity = "1";
                    element.style.transform = "translateX(0)";
                }, 200 + index * 100);
            });
        }
    }

    /**
     * Anima transição de botões
     * @param {HTMLElement} button
     */
    static animateButtonClick(button) {
        button.style.transform = "scale(0.95)";
        setTimeout(() => {
            button.style.transform = "scale(1)";
        }, 150);
    }
}

// === INICIALIZAÇÃO ===

document.addEventListener("DOMContentLoaded", function () {
    // Inicializa animações
    AnimationEffects.initPageAnimations();

    // Adiciona listeners para efeitos de botão
    const buttons = document.querySelectorAll(".btn");
    buttons.forEach((button) => {
        button.addEventListener("click", () => {
            AnimationEffects.animateButtonClick(button);
        });
    });

    console.log("Sistema de autenticação inicializado com sucesso");
});

// === EXPORTAÇÕES PARA USO GLOBAL ===
window.AuthValidator = AuthValidator;
window.VisualFeedback = VisualFeedback;
window.AnimationEffects = AnimationEffects;
