/**
 * SISTEMA DE OTIMIZAÇÃO DE CSS
 * Minifica e otimiza CSS dinamicamente
 */

class CSSOptimizer {
    constructor() {
        this.originalCSS = new Map();
        this.optimizedCSS = new Map();
        this.usedSelectors = new Set();
        this.init();
    }

    init() {
        this.analyzeCSSUsage();
        this.optimizeStylesheets();
        this.setupDynamicOptimization();
    }

    analyzeCSSUsage() {
        // Analisar todos os elementos da página
        const allElements = document.querySelectorAll('*');
        
        allElements.forEach(element => {
            // Adicionar classes
            element.classList.forEach(className => {
                this.usedSelectors.add(`.${className}`);
            });
            
            // Adicionar IDs
            if (element.id) {
                this.usedSelectors.add(`#${element.id}`);
            }
            
            // Adicionar tags
            this.usedSelectors.add(element.tagName.toLowerCase());
            
            // Adicionar pseudo-classes comuns
            if (element.matches(':hover')) {
                this.usedSelectors.add(`${element.tagName.toLowerCase()}:hover`);
            }
        });

        console.log(`CSS Optimizer: ${this.usedSelectors.size} seletores em uso encontrados`);
    }

    optimizeStylesheets() {
        const styleSheets = document.styleSheets;
        
        for (let i = 0; i < styleSheets.length; i++) {
            try {
                const styleSheet = styleSheets[i];
                if (this.isOptimizable(styleSheet)) {
                    this.processStyleSheet(styleSheet);
                }
            } catch (error) {
                console.warn('CSS Optimizer: Não foi possível acessar stylesheet:', error);
            }
        }
    }

    isOptimizable(styleSheet) {
        // Verificar se é um stylesheet local (não CDN)
        try {
            return styleSheet.href && 
                   (styleSheet.href.includes(window.location.origin) || 
                    !styleSheet.href.includes('http'));
        } catch (error) {
            return false;
        }
    }

    processStyleSheet(styleSheet) {
        try {
            const rules = styleSheet.cssRules || styleSheet.rules;
            const optimizedRules = [];
            
            for (let i = 0; i < rules.length; i++) {
                const rule = rules[i];
                
                if (rule.type === CSSRule.STYLE_RULE) {
                    if (this.isRuleUsed(rule)) {
                        optimizedRules.push(this.minifyRule(rule));
                    }
                } else if (rule.type === CSSRule.MEDIA_RULE) {
                    const optimizedMediaRule = this.processMediaRule(rule);
                    if (optimizedMediaRule) {
                        optimizedRules.push(optimizedMediaRule);
                    }
                } else {
                    // Manter outras regras (keyframes, etc.)
                    optimizedRules.push(rule.cssText);
                }
            }

            // Criar nova stylesheet otimizada
            this.createOptimizedStylesheet(optimizedRules, styleSheet.href);
            
        } catch (error) {
            console.warn('CSS Optimizer: Erro ao processar stylesheet:', error);
        }
    }

    isRuleUsed(rule) {
        const selectors = rule.selectorText.split(',');
        
        return selectors.some(selector => {
            const trimmedSelector = selector.trim();
            
            // Verificar seletores simples
            if (this.usedSelectors.has(trimmedSelector)) {
                return true;
            }
            
            // Verificar se algum elemento corresponde ao seletor
            try {
                return document.querySelector(trimmedSelector) !== null;
            } catch (error) {
                // Se o seletor é inválido, manter por segurança
                return true;
            }
        });
    }

    minifyRule(rule) {
        let cssText = rule.cssText;
        
        // Remover comentários
        cssText = cssText.replace(/\/\*[\s\S]*?\*\//g, '');
        
        // Remover espaços desnecessários
        cssText = cssText.replace(/\s+/g, ' ');
        cssText = cssText.replace(/\s*{\s*/g, '{');
        cssText = cssText.replace(/;\s*/g, ';');
        cssText = cssText.replace(/\s*}\s*/g, '}');
        cssText = cssText.replace(/:\s*/g, ':');
        
        // Remover último ponto e vírgula antes de }
        cssText = cssText.replace(/;}/g, '}');
        
        return cssText.trim();
    }

    processMediaRule(mediaRule) {
        const rules = mediaRule.cssRules || mediaRule.rules;
        const optimizedRules = [];
        
        for (let i = 0; i < rules.length; i++) {
            const rule = rules[i];
            if (rule.type === CSSRule.STYLE_RULE && this.isRuleUsed(rule)) {
                optimizedRules.push(this.minifyRule(rule));
            }
        }
        
        if (optimizedRules.length > 0) {
            return `@media ${mediaRule.media.mediaText}{${optimizedRules.join('')}}`;
        }
        
        return null;
    }

    createOptimizedStylesheet(rules, originalHref) {
        const optimizedCSS = rules.join('');
        
        // Criar nova tag style
        const style = document.createElement('style');
        style.setAttribute('data-optimized', 'true');
        style.setAttribute('data-original', originalHref || 'inline');
        style.textContent = optimizedCSS;
        
        // Adicionar ao head
        document.head.appendChild(style);
        
        // Desabilitar stylesheet original se possível
        try {
            const originalSheet = Array.from(document.styleSheets)
                .find(sheet => sheet.href === originalHref);
            if (originalSheet) {
                originalSheet.disabled = true;
            }
        } catch (error) {
            console.warn('CSS Optimizer: Não foi possível desabilitar stylesheet original');
        }
        
        console.log(`CSS Optimizer: Stylesheet otimizada criada (${optimizedCSS.length} caracteres)`);
    }

    setupDynamicOptimization() {
        // Observer para novos elementos
        if ('MutationObserver' in window) {
            const observer = new MutationObserver((mutations) => {
                let needsReoptimization = false;
                
                mutations.forEach(mutation => {
                    if (mutation.type === 'childList') {
                        mutation.addedNodes.forEach(node => {
                            if (node.nodeType === Node.ELEMENT_NODE) {
                                this.analyzeNewElement(node);
                                needsReoptimization = true;
                            }
                        });
                    }
                });
                
                if (needsReoptimization) {
                    this.throttledReoptimize();
                }
            });
            
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        }
    }

    analyzeNewElement(element) {
        // Analisar novo elemento e seus filhos
        const elements = [element, ...element.querySelectorAll('*')];
        
        elements.forEach(el => {
            el.classList.forEach(className => {
                this.usedSelectors.add(`.${className}`);
            });
            
            if (el.id) {
                this.usedSelectors.add(`#${el.id}`);
            }
            
            this.usedSelectors.add(el.tagName.toLowerCase());
        });
    }

    throttledReoptimize = this.throttle(() => {
        this.reoptimize();
    }, 1000);

    reoptimize() {
        // Remover stylesheets otimizadas antigas
        const optimizedStyles = document.querySelectorAll('style[data-optimized="true"]');
        optimizedStyles.forEach(style => style.remove());
        
        // Reabilitar originais
        Array.from(document.styleSheets).forEach(sheet => {
            if (sheet.disabled && sheet.href) {
                sheet.disabled = false;
            }
        });
        
        // Reotimizar
        this.optimizeStylesheets();
    }

    throttle(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Método público para forçar otimização
    optimize() {
        this.analyzeCSSUsage();
        this.optimizeStylesheets();
    }

    // Método público para obter estatísticas
    getStats() {
        const totalStylesheets = document.styleSheets.length;
        const optimizedStylesheets = document.querySelectorAll('style[data-optimized="true"]').length;
        const usedSelectors = this.usedSelectors.size;
        
        return {
            totalStylesheets,
            optimizedStylesheets,
            usedSelectors,
            optimizationRate: totalStylesheets > 0 ? (optimizedStylesheets / totalStylesheets * 100).toFixed(2) + '%' : '0%'
        };
    }
}

/**
 * SISTEMA DE COMPRESSÃO DE RECURSOS
 */
class ResourceCompressor {
    constructor() {
        this.compressionRatio = new Map();
        this.init();
    }

    init() {
        this.compressImages();
        this.optimizeScripts();
        this.setupResourceMonitoring();
    }

    compressImages() {
        const images = document.querySelectorAll('img');
        
        images.forEach(img => {
            this.optimizeImage(img);
        });
    }

    optimizeImage(img) {
        // Verificar se a imagem precisa de otimização
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        
        img.addEventListener('load', () => {
            const originalSize = this.getImageSize(img);
            
            if (originalSize > 100 * 1024) { // > 100KB
                this.compressImageToCanvas(img, canvas, ctx);
            }
        });
    }

    getImageSize(img) {
        // Estimar tamanho da imagem
        return img.naturalWidth * img.naturalHeight * 4; // 4 bytes por pixel (RGBA)
    }

    compressImageToCanvas(img, canvas, ctx) {
        // Redimensionar para tamanho ótimo
        const maxWidth = 1920;
        const maxHeight = 1080;
        
        let { width, height } = img;
        
        if (width > maxWidth) {
            height = (height * maxWidth) / width;
            width = maxWidth;
        }
        
        if (height > maxHeight) {
            width = (width * maxHeight) / height;
            height = maxHeight;
        }
        
        canvas.width = width;
        canvas.height = height;
        
        // Desenhar imagem comprimida
        ctx.drawImage(img, 0, 0, width, height);
        
        // Converter para blob com qualidade reduzida
        canvas.toBlob((blob) => {
            if (blob.size < this.getImageSize(img)) {
                const url = URL.createObjectURL(blob);
                img.src = url;
                
                console.log(`Resource Compressor: Imagem comprimida - economia de ${
                    ((this.getImageSize(img) - blob.size) / this.getImageSize(img) * 100).toFixed(2)
                }%`);
            }
        }, 'image/jpeg', 0.8);
    }

    optimizeScripts() {
        const scripts = document.querySelectorAll('script[src]');
        
        scripts.forEach(script => {
            if (this.shouldOptimizeScript(script)) {
                this.loadScriptOptimized(script);
            }
        });
    }

    shouldOptimizeScript(script) {
        const src = script.src;
        return src && 
               !src.includes('min.js') && 
               !src.includes('.min.') &&
               src.includes(window.location.origin);
    }

    loadScriptOptimized(script) {
        // Carregar script de forma assíncrona
        const optimizedScript = document.createElement('script');
        optimizedScript.async = true;
        optimizedScript.defer = true;
        optimizedScript.src = script.src;
        
        // Remover script original
        script.parentNode.replaceChild(optimizedScript, script);
    }

    setupResourceMonitoring() {
        // Monitorar performance de recursos
        if ('PerformanceObserver' in window) {
            const observer = new PerformanceObserver((list) => {
                list.getEntries().forEach(entry => {
                    if (entry.entryType === 'resource') {
                        this.analyzeResourcePerformance(entry);
                    }
                });
            });
            
            observer.observe({ entryTypes: ['resource'] });
        }
    }

    analyzeResourcePerformance(entry) {
        const duration = entry.duration;
        const size = entry.transferSize;
        
        if (duration > 1000) { // Mais de 1 segundo
            console.warn(`Resource Compressor: Recurso lento detectado - ${entry.name} (${duration}ms)`);
        }
        
        if (size > 500 * 1024) { // Mais de 500KB
            console.warn(`Resource Compressor: Recurso grande detectado - ${entry.name} (${(size / 1024).toFixed(2)}KB)`);
        }
    }

    getCompressionStats() {
        const entries = performance.getEntriesByType('resource');
        const totalSize = entries.reduce((sum, entry) => sum + (entry.transferSize || 0), 0);
        const totalDuration = entries.reduce((sum, entry) => sum + entry.duration, 0);
        
        return {
            totalResources: entries.length,
            totalSize: (totalSize / 1024).toFixed(2) + 'KB',
            averageLoadTime: (totalDuration / entries.length).toFixed(2) + 'ms',
            compressionRatio: Array.from(this.compressionRatio.values())
                .reduce((sum, ratio) => sum + ratio, 0) / this.compressionRatio.size || 0
        };
    }
}

// Exportar classes
window.CSSOptimizer = CSSOptimizer;
window.ResourceCompressor = ResourceCompressor;

// Auto-inicialização
document.addEventListener('DOMContentLoaded', () => {
    // Aguardar um pouco para que todos os recursos sejam carregados
    setTimeout(() => {
        window.cssOptimizer = new CSSOptimizer();
        window.resourceCompressor = new ResourceCompressor();
        
        console.log('CSS Optimizer e Resource Compressor inicializados');
        
        // Log das estatísticas após 5 segundos
        setTimeout(() => {
            console.log('CSS Optimizer Stats:', window.cssOptimizer.getStats());
            console.log('Resource Compressor Stats:', window.resourceCompressor.getCompressionStats());
        }, 5000);
    }, 2000);
});