/**
 * SISTEMA PWA - PROGRESSIVE WEB APP
 * Implementa funcionalidades de PWA para a plataforma EAD
 */

class PWAManager {
    constructor() {
        this.init();
    }

    init() {
        this.registerServiceWorker();
        this.handleInstallPrompt();
        this.createInstallButton();
        this.handleOfflineStatus();
    }

    async registerServiceWorker() {
        if ('serviceWorker' in navigator) {
            try {
                const registration = await navigator.serviceWorker.register('/assets/js/service-worker.js');
                console.log('Service Worker registrado com sucesso:', registration);
                
                // Verificar atualizações
                registration.addEventListener('updatefound', () => {
                    const newWorker = registration.installing;
                    newWorker.addEventListener('statechange', () => {
                        if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                            this.showUpdateNotification();
                        }
                    });
                });
            } catch (error) {
                console.error('Erro ao registrar Service Worker:', error);
            }
        }
    }

    handleInstallPrompt() {
        let deferredPrompt;

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            this.showInstallButton();
        });

        // Evento personalizado para instalar
        document.addEventListener('install-app', async () => {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                console.log(`Resultado da instalação: ${outcome}`);
                deferredPrompt = null;
                this.hideInstallButton();
            }
        });
    }

    createInstallButton() {
        const installButton = document.createElement('button');
        installButton.className = 'install-button';
        installButton.innerHTML = `
            <i class="fas fa-download"></i>
            <span>Instalar App</span>
        `;
        installButton.style.cssText = `
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: var(--primary-color);
            color: var(--text-inverse);
            border: none;
            border-radius: var(--radius-full);
            padding: var(--spacing-md) var(--spacing-lg);
            display: none;
            align-items: center;
            gap: var(--spacing-sm);
            cursor: pointer;
            box-shadow: var(--shadow-lg);
            transition: all var(--transition-normal);
            z-index: 1000;
            font-family: var(--font-primary);
            font-weight: 500;
        `;

        installButton.addEventListener('click', () => {
            document.dispatchEvent(new CustomEvent('install-app'));
        });

        installButton.addEventListener('mouseenter', () => {
            installButton.style.transform = 'scale(1.05)';
            installButton.style.boxShadow = 'var(--shadow-xl)';
        });

        installButton.addEventListener('mouseleave', () => {
            installButton.style.transform = 'scale(1)';
            installButton.style.boxShadow = 'var(--shadow-lg)';
        });

        document.body.appendChild(installButton);
        this.installButton = installButton;
    }

    showInstallButton() {
        if (this.installButton) {
            this.installButton.style.display = 'flex';
            setTimeout(() => {
                this.installButton.style.opacity = '1';
                this.installButton.style.transform = 'translateY(0)';
            }, 100);
        }
    }

    hideInstallButton() {
        if (this.installButton) {
            this.installButton.style.opacity = '0';
            this.installButton.style.transform = 'translateY(20px)';
            setTimeout(() => {
                this.installButton.style.display = 'none';
            }, 300);
        }
    }

    showUpdateNotification() {
        if (window.notificationManager) {
            const notification = window.notificationManager.show(
                'Nova versão disponível! Recarregue a página para atualizar.',
                'info',
                0 // Não remover automaticamente
            );

            // Adicionar botão de atualização
            const updateButton = document.createElement('button');
            updateButton.textContent = 'Atualizar';
            updateButton.className = 'btn btn-sm btn-primary';
            updateButton.style.marginLeft = 'var(--spacing-sm)';
            updateButton.addEventListener('click', () => {
                window.location.reload();
            });

            notification.querySelector('div').appendChild(updateButton);
        }
    }

    handleOfflineStatus() {
        const updateOnlineStatus = () => {
            const isOnline = navigator.onLine;
            const statusIndicator = this.getOrCreateStatusIndicator();
            
            if (isOnline) {
                statusIndicator.textContent = 'Online';
                statusIndicator.className = 'status-indicator online';
            } else {
                statusIndicator.textContent = 'Offline';
                statusIndicator.className = 'status-indicator offline';
            }
        };

        window.addEventListener('online', updateOnlineStatus);
        window.addEventListener('offline', updateOnlineStatus);
        updateOnlineStatus(); // Verificar status inicial
    }

    getOrCreateStatusIndicator() {
        let indicator = document.querySelector('.status-indicator');
        if (!indicator) {
            indicator = document.createElement('div');
            indicator.className = 'status-indicator';
            indicator.style.cssText = `
                position: fixed;
                top: 10px;
                left: 50%;
                transform: translateX(-50%);
                padding: var(--spacing-xs) var(--spacing-md);
                border-radius: var(--radius-full);
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                z-index: 1001;
                transition: all var(--transition-normal);
            `;
            document.body.appendChild(indicator);
        }
        return indicator;
    }
}

/**
 * SISTEMA DE LAZY LOADING DE IMAGENS
 */
class LazyLoadManager {
    constructor() {
        this.init();
    }

    init() {
        this.setupIntersectionObserver();
        this.processExistingImages();
    }

    setupIntersectionObserver() {
        if ('IntersectionObserver' in window) {
            this.observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        this.loadImage(entry.target);
                        this.observer.unobserve(entry.target);
                    }
                });
            }, {
                rootMargin: '50px 0px',
                threshold: 0.01
            });
        }
    }

    processExistingImages() {
        const lazyImages = document.querySelectorAll('img[data-src]');
        lazyImages.forEach(img => {
            if (this.observer) {
                this.observer.observe(img);
            } else {
                // Fallback para navegadores sem suporte
                this.loadImage(img);
            }
        });
    }

    loadImage(img) {
        const src = img.dataset.src;
        if (!src) return;

        // Criar uma nova imagem para pré-carregar
        const imageLoader = new Image();
        imageLoader.onload = () => {
            img.src = src;
            img.classList.add('loaded');
            img.removeAttribute('data-src');
        };
        imageLoader.onerror = () => {
            img.classList.add('error');
            console.error('Erro ao carregar imagem:', src);
        };
        imageLoader.src = src;

        // Adicionar classe de carregamento
        img.classList.add('loading');
    }

    // Método público para observar novas imagens
    observeImage(img) {
        if (this.observer && img.dataset.src) {
            this.observer.observe(img);
        }
    }
}

/**
 * SISTEMA DE MINIFICAÇÃO E OTIMIZAÇÃO
 */
class OptimizationManager {
    constructor() {
        this.init();
    }

    init() {
        this.optimizeImages();
        this.compressCSS();
        this.deferNonCriticalJS();
        this.preloadCriticalResources();
    }

    optimizeImages() {
        const images = document.querySelectorAll('img');
        images.forEach(img => {
            // Adicionar loading lazy se não especificado
            if (!img.hasAttribute('loading')) {
                img.loading = 'lazy';
            }

            // Adicionar decode async para melhor performance
            img.decoding = 'async';

            // Otimizar tamanho baseado no viewport
            this.optimizeImageSize(img);
        });
    }

    optimizeImageSize(img) {
        if (img.dataset.sizes) {
            const sizes = JSON.parse(img.dataset.sizes);
            const viewport = window.innerWidth;
            
            let bestSize = sizes[0];
            for (const size of sizes) {
                if (viewport >= size.minWidth && size.width <= viewport) {
                    bestSize = size;
                }
            }

            if (bestSize && img.src !== bestSize.src) {
                img.src = bestSize.src;
            }
        }
    }

    compressCSS() {
        // Remover estilos não utilizados (simplified version)
        const unusedSelectors = this.findUnusedCSS();
        unusedSelectors.forEach(selector => {
            console.log('Seletor não utilizado encontrado:', selector);
        });
    }

    findUnusedCSS() {
        const usedSelectors = new Set();
        const allElements = document.querySelectorAll('*');
        
        allElements.forEach(element => {
            // Adicionar classes
            element.classList.forEach(className => {
                usedSelectors.add(`.${className}`);
            });
            
            // Adicionar ID
            if (element.id) {
                usedSelectors.add(`#${element.id}`);
            }
            
            // Adicionar tag
            usedSelectors.add(element.tagName.toLowerCase());
        });

        return Array.from(usedSelectors);
    }

    deferNonCriticalJS() {
        const scripts = document.querySelectorAll('script[data-defer]');
        scripts.forEach(script => {
            if (script.src) {
                const newScript = document.createElement('script');
                newScript.src = script.src;
                newScript.async = true;
                document.head.appendChild(newScript);
                script.remove();
            }
        });
    }

    preloadCriticalResources() {
        const criticalResources = [
            { href: '/assets/css/modern-theme.css', as: 'style' },
            { href: '/assets/js/theme-toggle.js', as: 'script' },
            { href: 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap', as: 'style' }
        ];

        criticalResources.forEach(resource => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.href = resource.href;
            link.as = resource.as;
            if (resource.as === 'style') {
                link.onload = () => {
                    link.rel = 'stylesheet';
                };
            }
            document.head.appendChild(link);
        });
    }
}

// CSS adicional para PWA e otimizações
const pwaStyles = `
    .status-indicator.online {
        background: var(--success-color);
        color: var(--text-inverse);
    }
    
    .status-indicator.offline {
        background: var(--danger-color);
        color: var(--text-inverse);
    }
    
    img.loading {
        opacity: 0.5;
        filter: blur(2px);
        transition: all var(--transition-normal);
    }
    
    img.loaded {
        opacity: 1;
        filter: blur(0);
    }
    
    img.error {
        opacity: 0.3;
        filter: grayscale(100%);
    }
    
    .install-button {
        opacity: 0;
        transform: translateY(20px);
        transition: all var(--transition-normal);
    }
    
    @media (display-mode: standalone) {
        .install-button {
            display: none !important;
        }
    }
`;

// Adicionar estilos ao documento
const styleSheet = document.createElement('style');
styleSheet.textContent = pwaStyles;
document.head.appendChild(styleSheet);

// Exportar classes para uso global
window.PWAManager = PWAManager;
window.LazyLoadManager = LazyLoadManager;
window.OptimizationManager = OptimizationManager;

// Auto-inicialização
document.addEventListener('DOMContentLoaded', () => {
    window.pwaManager = new PWAManager();
    window.lazyLoadManager = new LazyLoadManager();
    window.optimizationManager = new OptimizationManager();
});