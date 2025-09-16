/**
 * SISTEMA DE ALTERNÂNCIA DE TEMA - PLATAFORMA EAD
 * Gerencia a troca entre modo claro e escuro
 */

class ThemeManager {
    constructor() {
        this.themeKey = 'plataforma-ead-theme';
        this.availableThemes = ['light', 'dark', 'ocean', 'forest', 'sunset', 'neon', 'high-contrast'];
        this.currentTheme = this.getStoredTheme() || 'light';
        this.init();
    }

    init() {
        this.createThemeSelector();
        this.applyTheme(this.currentTheme);
        this.bindEvents();
    }

    createThemeSelector() {
        // Criar o seletor de tema se não existir
        if (!document.querySelector('.theme-selector')) {
            const selector = document.createElement('div');
            selector.className = 'theme-selector';
            selector.innerHTML = `
                <button class="theme-toggle" aria-label="Alternar tema">
                    <i class="fas fa-palette"></i>
                </button>
                <div class="theme-dropdown">
                    <div class="theme-option" data-theme="light">
                        <i class="fas fa-sun"></i>
                        <span>Claro</span>
                    </div>
                    <div class="theme-option" data-theme="dark">
                        <i class="fas fa-moon"></i>
                        <span>Escuro</span>
                    </div>
                    <div class="theme-option" data-theme="ocean">
                        <i class="fas fa-water"></i>
                        <span>Oceano</span>
                    </div>
                    <div class="theme-option" data-theme="forest">
                        <i class="fas fa-tree"></i>
                        <span>Floresta</span>
                    </div>
                    <div class="theme-option" data-theme="sunset">
                        <i class="fas fa-mountain"></i>
                        <span>Pôr do Sol</span>
                    </div>
                    <div class="theme-option" data-theme="neon">
                        <i class="fas fa-bolt"></i>
                        <span>Neon</span>
                    </div>
                    <div class="theme-option" data-theme="high-contrast">
                        <i class="fas fa-adjust"></i>
                        <span>Alto Contraste</span>
                    </div>
                </div>
            `;
            document.body.appendChild(selector);
        }
    }

    bindEvents() {
        const toggle = document.querySelector('.theme-toggle');
        const dropdown = document.querySelector('.theme-dropdown');
        const themeOptions = document.querySelectorAll('.theme-option');

        if (toggle) {
            toggle.addEventListener('click', (e) => {
                e.stopPropagation();
                this.toggleDropdown();
            });
        }

        // Bind theme selection
        themeOptions.forEach(option => {
            option.addEventListener('click', (e) => {
                const theme = e.currentTarget.dataset.theme;
                this.setTheme(theme);
                this.hideDropdown();
            });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', () => {
            this.hideDropdown();
        });

        // Prevent dropdown from closing when clicking inside
        if (dropdown) {
            dropdown.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        }

        // Detectar mudanças de tema do sistema
        if (window.matchMedia) {
            const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
            mediaQuery.addEventListener('change', (e) => {
                if (!this.getStoredTheme()) {
                    this.applyTheme(e.matches ? 'dark' : 'light');
                }
            });
        }
    }

    toggleDropdown() {
        const dropdown = document.querySelector('.theme-dropdown');
        if (dropdown) {
            dropdown.classList.toggle('show');
            this.animateToggle();
        }
    }

    hideDropdown() {
        const dropdown = document.querySelector('.theme-dropdown');
        if (dropdown) {
            dropdown.classList.remove('show');
        }
    }

    toggleTheme() {
        const currentIndex = this.availableThemes.indexOf(this.currentTheme);
        const nextIndex = (currentIndex + 1) % this.availableThemes.length;
        const nextTheme = this.availableThemes[nextIndex];
        this.setTheme(nextTheme);
    }

    applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        this.currentTheme = theme;
        
        // Atualizar indicador visual no dropdown
        this.updateThemeIndicator(theme);

        // Adicionar classe para animações
        document.body.classList.add('theme-transition');
        setTimeout(() => {
            document.body.classList.remove('theme-transition');
        }, 300);

        // Disparar evento personalizado para outros componentes
        document.dispatchEvent(new CustomEvent('theme-changed', { 
            detail: { theme } 
        }));
    }

    updateThemeIndicator(theme) {
        const options = document.querySelectorAll('.theme-option');
        options.forEach(option => {
            option.classList.remove('active');
            if (option.dataset.theme === theme) {
                option.classList.add('active');
            }
        });
    }

    storeTheme(theme) {
        try {
            localStorage.setItem(this.themeKey, theme);
        } catch (e) {
            console.warn('Não foi possível salvar o tema:', e);
        }
    }

    getStoredTheme() {
        try {
            return localStorage.getItem(this.themeKey);
        } catch (e) {
            console.warn('Não foi possível carregar o tema:', e);
            return null;
        }
    }

    animateToggle() {
        const toggle = document.querySelector('.theme-toggle');
        if (toggle) {
            toggle.style.transform = 'scale(0.8)';
            setTimeout(() => {
                toggle.style.transform = 'scale(1)';
            }, 150);
        }
    }

    // Método público para definir tema programaticamente
    setTheme(theme) {
        if (theme === 'light' || theme === 'dark') {
            this.currentTheme = theme;
            this.applyTheme(theme);
            this.storeTheme(theme);
        }
    }

    // Método público para obter tema atual
    getCurrentTheme() {
        return this.currentTheme;
    }
}

/**
 * SISTEMA DE ANIMAÇÕES E INTERAÇÕES
 */
class AnimationManager {
    constructor() {
        this.init();
    }

    init() {
        this.observeElements();
        this.bindScrollAnimations();
        this.bindHoverEffects();
    }

    observeElements() {
        // Intersection Observer para animações de entrada
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            // Observar cards de estatísticas
            document.querySelectorAll('.stat-card').forEach(card => {
                observer.observe(card);
            });

            // Observar cards de conteúdo
            document.querySelectorAll('.card').forEach(card => {
                observer.observe(card);
            });
        }
    }

    bindScrollAnimations() {
        let ticking = false;

        const updateScrollAnimations = () => {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelectorAll('.parallax');
            
            parallax.forEach(element => {
                const speed = element.dataset.speed || 0.5;
                const yPos = -(scrolled * speed);
                element.style.transform = `translateY(${yPos}px)`;
            });

            ticking = false;
        };

        const requestTick = () => {
            if (!ticking) {
                requestAnimationFrame(updateScrollAnimations);
                ticking = true;
            }
        };

        window.addEventListener('scroll', requestTick);
    }

    bindHoverEffects() {
        // Efeito de hover para cards
        document.querySelectorAll('.card, .stat-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-4px)';
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
            });
        });

        // Efeito de ripple para botões
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('click', (e) => {
                this.createRippleEffect(e, button);
            });
        });
    }

    createRippleEffect(event, element) {
        const ripple = document.createElement('span');
        const rect = element.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;

        ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        `;

        element.style.position = 'relative';
        element.style.overflow = 'hidden';
        element.appendChild(ripple);

        setTimeout(() => {
            ripple.remove();
        }, 600);
    }
}

/**
 * SISTEMA DE NOTIFICAÇÕES MODERNAS
 */
class NotificationManager {
    constructor() {
        this.container = null;
        this.init();
    }

    init() {
        this.createContainer();
    }

    createContainer() {
        this.container = document.createElement('div');
        this.container.className = 'notification-container';
        this.container.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
        `;
        document.body.appendChild(this.container);
    }

    show(message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.style.cssText = `
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: var(--spacing-lg);
            margin-bottom: var(--spacing-md);
            box-shadow: var(--shadow-lg);
            transform: translateX(100%);
            transition: transform var(--transition-normal);
            position: relative;
            overflow: hidden;
        `;

        const icon = this.getIcon(type);
        notification.innerHTML = `
            <div style="display: flex; align-items: center; gap: var(--spacing-sm);">
                <i class="${icon}" style="color: var(--${type}-color); font-size: 1.25rem;"></i>
                <span style="flex: 1; color: var(--text-primary);">${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" style="
                    background: none; border: none; color: var(--text-muted); 
                    cursor: pointer; padding: 0; font-size: 1.25rem;
                ">&times;</button>
            </div>
        `;

        this.container.appendChild(notification);

        // Animar entrada
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);

        // Auto remover
        if (duration > 0) {
            setTimeout(() => {
                this.remove(notification);
            }, duration);
        }

        return notification;
    }

    remove(notification) {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }

    getIcon(type) {
        const icons = {
            success: 'fas fa-check-circle',
            error: 'fas fa-exclamation-circle',
            warning: 'fas fa-exclamation-triangle',
            info: 'fas fa-info-circle'
        };
        return icons[type] || icons.info;
    }
}

/**
 * SISTEMA DE MODAIS MODERNOS
 */
class ModalManager {
    constructor() {
        this.activeModal = null;
        this.init();
    }

    init() {
        this.bindEvents();
    }

    bindEvents() {
        // Fechar modal com ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.activeModal) {
                this.close(this.activeModal);
            }
        });
    }

    open(modalId, options = {}) {
        const modal = document.getElementById(modalId);
        if (!modal) {
            console.error('Modal não encontrado:', modalId);
            return;
        }

        // Criar overlay se não existir
        let overlay = modal.querySelector('.modal-overlay');
        if (!overlay) {
            overlay = this.createModalStructure(modal, options);
        }

        // Mostrar modal
        overlay.classList.add('show');
        this.activeModal = modalId;
        document.body.style.overflow = 'hidden';

        // Focar no primeiro elemento focável
        setTimeout(() => {
            const focusable = modal.querySelector('input, button, select, textarea, [tabindex]:not([tabindex="-1"])');
            if (focusable) focusable.focus();
        }, 300);

        return modal;
    }

    close(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        const overlay = modal.querySelector('.modal-overlay');
        if (overlay) {
            overlay.classList.remove('show');
            setTimeout(() => {
                document.body.style.overflow = '';
                this.activeModal = null;
            }, 300);
        }
    }

    createModalStructure(modal, options) {
        const overlay = document.createElement('div');
        overlay.className = 'modal-overlay';
        
        const modalContent = document.createElement('div');
        modalContent.className = 'modal';
        
        // Header
        if (options.title) {
            const header = document.createElement('div');
            header.className = 'modal-header';
            header.innerHTML = `
                <h3 class="modal-title">${options.title}</h3>
                <button class="modal-close" onclick="window.modalManager.close('${modal.id}')">
                    <i class="fas fa-times"></i>
                </button>
            `;
            modalContent.appendChild(header);
        }

        // Body
        const body = document.createElement('div');
        body.className = 'modal-body';
        body.innerHTML = modal.innerHTML;
        modalContent.appendChild(body);

        // Footer
        if (options.buttons) {
            const footer = document.createElement('div');
            footer.className = 'modal-footer';
            options.buttons.forEach(button => {
                const btn = document.createElement('button');
                btn.className = button.class || 'btn btn-primary';
                btn.textContent = button.text;
                btn.onclick = button.onclick;
                footer.appendChild(btn);
            });
            modalContent.appendChild(footer);
        }

        overlay.appendChild(modalContent);
        modal.innerHTML = '';
        modal.appendChild(overlay);

        // Fechar ao clicar no overlay
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                this.close(modal.id);
            }
        });

        return overlay;
    }
}

/**
 * SISTEMA DE CARROSSEL
 */
class CarouselManager {
    constructor(element, options = {}) {
        this.element = element;
        this.options = {
            autoplay: options.autoplay || false,
            interval: options.interval || 5000,
            showIndicators: options.showIndicators !== false,
            showControls: options.showControls !== false,
            ...options
        };
        this.currentSlide = 0;
        this.slides = [];
        this.autoplayTimer = null;
        this.init();
    }

    init() {
        this.setupCarousel();
        this.bindEvents();
        if (this.options.autoplay) {
            this.startAutoplay();
        }
    }

    setupCarousel() {
        const slides = this.element.querySelectorAll('.carousel-slide');
        this.slides = Array.from(slides);
        
        if (this.slides.length === 0) return;

        // Criar estrutura
        const inner = document.createElement('div');
        inner.className = 'carousel-inner';
        
        this.slides.forEach(slide => {
            inner.appendChild(slide);
        });

        this.element.innerHTML = '';
        this.element.appendChild(inner);

        // Adicionar controles
        if (this.options.showControls && this.slides.length > 1) {
            this.addControls();
        }

        // Adicionar indicadores
        if (this.options.showIndicators && this.slides.length > 1) {
            this.addIndicators();
        }

        this.updateSlidePosition();
    }

    addControls() {
        const prevBtn = document.createElement('button');
        prevBtn.className = 'carousel-controls carousel-prev';
        prevBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
        prevBtn.addEventListener('click', () => this.prevSlide());

        const nextBtn = document.createElement('button');
        nextBtn.className = 'carousel-controls carousel-next';
        nextBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
        nextBtn.addEventListener('click', () => this.nextSlide());

        this.element.appendChild(prevBtn);
        this.element.appendChild(nextBtn);
    }

    addIndicators() {
        const indicators = document.createElement('div');
        indicators.className = 'carousel-indicators';

        this.slides.forEach((_, index) => {
            const indicator = document.createElement('div');
            indicator.className = 'carousel-indicator';
            if (index === 0) indicator.classList.add('active');
            indicator.addEventListener('click', () => this.goToSlide(index));
            indicators.appendChild(indicator);
        });

        this.element.appendChild(indicators);
    }

    updateSlidePosition() {
        const inner = this.element.querySelector('.carousel-inner');
        if (inner) {
            inner.style.transform = `translateX(-${this.currentSlide * 100}%)`;
        }

        // Atualizar indicadores
        const indicators = this.element.querySelectorAll('.carousel-indicator');
        indicators.forEach((indicator, index) => {
            indicator.classList.toggle('active', index === this.currentSlide);
        });
    }

    nextSlide() {
        this.currentSlide = (this.currentSlide + 1) % this.slides.length;
        this.updateSlidePosition();
        this.resetAutoplay();
    }

    prevSlide() {
        this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
        this.updateSlidePosition();
        this.resetAutoplay();
    }

    goToSlide(index) {
        this.currentSlide = index;
        this.updateSlidePosition();
        this.resetAutoplay();
    }

    startAutoplay() {
        this.autoplayTimer = setInterval(() => {
            this.nextSlide();
        }, this.options.interval);
    }

    stopAutoplay() {
        if (this.autoplayTimer) {
            clearInterval(this.autoplayTimer);
            this.autoplayTimer = null;
        }
    }

    resetAutoplay() {
        if (this.options.autoplay) {
            this.stopAutoplay();
            this.startAutoplay();
        }
    }

    bindEvents() {
        // Pausar autoplay no hover
        this.element.addEventListener('mouseenter', () => {
            if (this.options.autoplay) this.stopAutoplay();
        });

        this.element.addEventListener('mouseleave', () => {
            if (this.options.autoplay) this.startAutoplay();
        });

        // Suporte a touch/swipe
        let startX = 0;
        let endX = 0;

        this.element.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
        });

        this.element.addEventListener('touchend', (e) => {
            endX = e.changedTouches[0].clientX;
            const diff = startX - endX;
            
            if (Math.abs(diff) > 50) { // Mínimo de 50px para swipe
                if (diff > 0) {
                    this.nextSlide();
                } else {
                    this.prevSlide();
                }
            }
        });
    }
}

/**
 * SISTEMA DE TOOLTIPS AVANÇADO
 */
class TooltipManager {
    constructor() {
        this.tooltips = new Map();
        this.init();
    }

    init() {
        this.bindEvents();
    }

    bindEvents() {
        document.addEventListener('mouseenter', (e) => {
            if (e.target.hasAttribute('data-tooltip')) {
                this.show(e.target);
            }
        }, true);

        document.addEventListener('mouseleave', (e) => {
            if (e.target.hasAttribute('data-tooltip')) {
                this.hide(e.target);
            }
        }, true);
    }

    show(element) {
        const text = element.getAttribute('data-tooltip');
        const position = element.getAttribute('data-tooltip-position') || 'top';
        
        if (!text) return;

        const tooltip = document.createElement('div');
        tooltip.className = `tooltip-popup tooltip-${position}`;
        tooltip.textContent = text;
        
        document.body.appendChild(tooltip);
        this.tooltips.set(element, tooltip);

        // Posicionar tooltip
        this.positionTooltip(element, tooltip, position);

        // Mostrar com animação
        requestAnimationFrame(() => {
            tooltip.style.opacity = '1';
            tooltip.style.transform = 'translateY(0)';
        });
    }

    hide(element) {
        const tooltip = this.tooltips.get(element);
        if (tooltip) {
            tooltip.style.opacity = '0';
            tooltip.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                if (tooltip.parentNode) {
                    tooltip.parentNode.removeChild(tooltip);
                }
                this.tooltips.delete(element);
            }, 200);
        }
    }

    positionTooltip(element, tooltip, position) {
        const rect = element.getBoundingClientRect();
        const tooltipRect = tooltip.getBoundingClientRect();
        
        let top, left;

        switch (position) {
            case 'top':
                top = rect.top - tooltipRect.height - 10;
                left = rect.left + (rect.width - tooltipRect.width) / 2;
                break;
            case 'bottom':
                top = rect.bottom + 10;
                left = rect.left + (rect.width - tooltipRect.width) / 2;
                break;
            case 'left':
                top = rect.top + (rect.height - tooltipRect.height) / 2;
                left = rect.left - tooltipRect.width - 10;
                break;
            case 'right':
                top = rect.top + (rect.height - tooltipRect.height) / 2;
                left = rect.right + 10;
                break;
        }

        tooltip.style.position = 'fixed';
        tooltip.style.top = `${top}px`;
        tooltip.style.left = `${left}px`;
        tooltip.style.zIndex = '1000';
    }
}

/**
 * INICIALIZAÇÃO GLOBAL
 */
document.addEventListener('DOMContentLoaded', () => {
    // Inicializar gerenciadores
    window.themeManager = new ThemeManager();
    window.animationManager = new AnimationManager();
    window.notificationManager = new NotificationManager();
    window.modalManager = new ModalManager();
    window.tooltipManager = new TooltipManager();

    // Inicializar carrosseis
    document.querySelectorAll('.carousel').forEach(carousel => {
        const options = {
            autoplay: carousel.hasAttribute('data-autoplay'),
            interval: parseInt(carousel.getAttribute('data-interval')) || 5000
        };
        new CarouselManager(carousel, options);
    });

    // Adicionar estilos para animações
    const style = document.createElement('style');
    style.textContent = `
        .theme-transition * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease !important;
        }
        
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        .notification-container {
            pointer-events: none;
        }
        
        .notification-container .notification {
            pointer-events: auto;
        }

        .tooltip-popup {
            background: var(--bg-card);
            color: var(--text-primary);
            padding: var(--spacing-xs) var(--spacing-sm);
            border-radius: var(--radius-md);
            font-size: 0.75rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            opacity: 0;
            transform: translateY(-10px);
            transition: all var(--transition-fast);
            pointer-events: none;
            white-space: nowrap;
            max-width: 200px;
            word-wrap: break-word;
            white-space: normal;
        }
    `;
    document.head.appendChild(style);

    // Adicionar classe de carregamento
    document.body.classList.add('loaded');
});

// Exportar para uso global
window.ThemeManager = ThemeManager;
window.AnimationManager = AnimationManager;
window.NotificationManager = NotificationManager;
window.ModalManager = ModalManager;
window.CarouselManager = CarouselManager;
window.TooltipManager = TooltipManager;
