/**
 * Efectos Épicos Optimizados para Thaloria-Global
 * Optimizado para máximo rendimiento
 */

(function() {
    'use strict';

    // ============================================
    // EFECTOS DE PARTÍCULAS EN EL CURSOR (OPTIMIZADO)
    // ============================================
    let particleTrail = [];
    let lastMouseX = 0;
    let lastMouseY = 0;
    let animationFrame = null;
    let isThrottled = false;

    function createCursorParticle(x, y) {
        if (particleTrail.length > 15) return; // Limitar partículas
        
        const particle = document.createElement('div');
        particle.className = 'epic-cursor-particle';
        particle.style.cssText = `
            position: fixed;
            width: 4px;
            height: 4px;
            background: radial-gradient(circle, rgba(255, 0, 0, 0.8), rgba(139, 0, 0, 0.4));
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            left: ${x}px;
            top: ${y}px;
            opacity: 1;
            transform: translate(-50%, -50%);
            transition: opacity 0.3s ease, transform 0.3s ease;
        `;
        document.body.appendChild(particle);
        
        particleTrail.push({
            element: particle,
            x: x,
            y: y,
            life: 1.0
        });

        setTimeout(() => {
            if (particle.parentNode) {
                particle.style.opacity = '0';
                particle.style.transform = 'translate(-50%, -50%) scale(0)';
                setTimeout(() => {
                    if (particle.parentNode) {
                        particle.parentNode.removeChild(particle);
                    }
                }, 300);
            }
        }, 500);
    }

    function throttleMouseMove(e) {
        if (isThrottled) return;
        isThrottled = true;
        
        requestAnimationFrame(() => {
            const deltaX = Math.abs(e.clientX - lastMouseX);
            const deltaY = Math.abs(e.clientY - lastMouseY);
            
            if (deltaX > 3 || deltaY > 3) {
                createCursorParticle(e.clientX, e.clientY);
                lastMouseX = e.clientX;
                lastMouseY = e.clientY;
            }
            
            isThrottled = false;
        });
    }

    // Solo activar en dispositivos no móviles
    if (window.innerWidth > 768 && !('ontouchstart' in window)) {
        document.addEventListener('mousemove', throttleMouseMove, { passive: true });
    }

    // ============================================
    // CONTADOR DE JUGADORES ONLINE ANIMADO
    // ============================================
    function animateCounter(element, target, duration = 1000) {
        if (!element) return;
        
        const start = parseInt(element.textContent) || 0;
        const increment = (target - start) / (duration / 16);
        let current = start;
        
        const updateCounter = () => {
            current += increment;
            if ((increment > 0 && current >= target) || (increment < 0 && current <= target)) {
                element.textContent = target;
                return;
            }
            element.textContent = Math.floor(current);
            requestAnimationFrame(updateCounter);
        };
        
        updateCounter();
    }

    // Observar cambios en contadores
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.type === 'childList' || mutation.type === 'characterData') {
                const target = parseInt(mutation.target.textContent);
                if (!isNaN(target)) {
                    animateCounter(mutation.target, target);
                }
            }
        });
    });

    // Observar elementos con números (optimizado)
    const numberElements = document.querySelectorAll('[class*="online"], [class*="players"], [id*="online"], [id*="players"]');
    numberElements.forEach(el => {
        if (el.textContent.match(/\d+/)) {
            observer.observe(el, { childList: true, characterData: true, subtree: true });
        }
    });

    // ============================================
    // SISTEMA DE NOTIFICACIONES TOAST
    // ============================================
    function showToast(message, type = 'info', duration = 3000) {
        const toast = document.createElement('div');
        toast.className = `epic-toast epic-toast-${type}`;
        toast.textContent = message;
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, rgba(20, 0, 0, 0.95), rgba(10, 0, 0, 0.98));
            border: 2px solid rgba(255, 0, 0, 0.6);
            color: #ffd700;
            padding: 15px 20px;
            border-radius: 5px;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.5);
            z-index: 10000;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease;
            max-width: 300px;
            font-size: 14px;
            text-shadow: 0 0 5px rgba(255, 215, 0, 0.8);
        `;
        
        document.body.appendChild(toast);
        
        requestAnimationFrame(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translateX(0)';
        });
        
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 300);
        }, duration);
    }

    // Exponer función globalmente
    window.showEpicToast = showToast;

    // ============================================
    // TOOLTIPS MEJORADOS
    // ============================================
    function initTooltips() {
        const tooltipElements = document.querySelectorAll('[title], [data-tooltip]');
        
        tooltipElements.forEach(el => {
            const originalTitle = el.getAttribute('title') || el.getAttribute('data-tooltip');
            if (!originalTitle) return;
            
            el.removeAttribute('title');
            el.setAttribute('data-epic-tooltip', originalTitle);
            
            el.addEventListener('mouseenter', function(e) {
                const tooltip = document.createElement('div');
                tooltip.className = 'epic-tooltip';
                tooltip.textContent = originalTitle;
                tooltip.style.cssText = `
                    position: absolute;
                    background: linear-gradient(135deg, rgba(20, 0, 0, 0.95), rgba(10, 0, 0, 0.98));
                    border: 1px solid rgba(255, 0, 0, 0.6);
                    color: #ffd700;
                    padding: 8px 12px;
                    border-radius: 4px;
                    box-shadow: 0 0 10px rgba(255, 0, 0, 0.5);
                    z-index: 10001;
                    pointer-events: none;
                    font-size: 12px;
                    white-space: nowrap;
                    opacity: 0;
                    transform: translateY(-5px);
                    transition: all 0.2s ease;
                `;
                
                document.body.appendChild(tooltip);
                
                const rect = el.getBoundingClientRect();
                tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
                tooltip.style.top = (rect.top - tooltip.offsetHeight - 8) + 'px';
                
                requestAnimationFrame(() => {
                    tooltip.style.opacity = '1';
                    tooltip.style.transform = 'translateY(0)';
                });
                
                el._epicTooltip = tooltip;
            });
            
            el.addEventListener('mouseleave', function() {
                if (el._epicTooltip) {
                    el._epicTooltip.style.opacity = '0';
                    el._epicTooltip.style.transform = 'translateY(-5px)';
                    setTimeout(() => {
                        if (el._epicTooltip && el._epicTooltip.parentNode) {
                            el._epicTooltip.parentNode.removeChild(el._epicTooltip);
                        }
                        el._epicTooltip = null;
                    }, 200);
                }
            });
        });
    }

    // Inicializar tooltips después de carga
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTooltips);
    } else {
        initTooltips();
    }

    // ============================================
    // EFECTOS EN EL LOGO AL HACER CLIC
    // ============================================
    const logo = document.getElementById('TibiaLogoArtworkTop');
    if (logo) {
        logo.addEventListener('click', function(e) {
            this.style.transform = 'scale(0.95)';
            this.style.filter = 'drop-shadow(0 0 20px rgba(255, 0, 0, 0.8))';
            
            setTimeout(() => {
                this.style.transform = 'scale(1)';
                this.style.filter = '';
            }, 150);
        });
    }

    // ============================================
    // LOADING SPINNER ÉPICO
    // ============================================
    function createLoadingSpinner() {
        if (!document.body) {
            setTimeout(createLoadingSpinner, 100);
            return;
        }
        const spinner = document.createElement('div');
        spinner.id = 'epic-loading-spinner';
        spinner.style.cssText = `
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60px;
            height: 60px;
            border: 4px solid rgba(139, 0, 0, 0.3);
            border-top-color: rgba(255, 0, 0, 0.8);
            border-radius: 50%;
            animation: epic-spin 1s linear infinite;
            z-index: 99999;
            display: none;
            box-shadow: 0 0 20px rgba(255, 0, 0, 0.5);
        `;
        document.body.appendChild(spinner);
        
        // Agregar animación CSS
        if (!document.getElementById('epic-spinner-style')) {
            const style = document.createElement('style');
            style.id = 'epic-spinner-style';
            style.textContent = `
                @keyframes epic-spin {
                    to { transform: translate(-50%, -50%) rotate(360deg); }
                }
            `;
            document.head.appendChild(style);
        }
    }

    createLoadingSpinner();

    // Función para mostrar/ocultar spinner
    window.showEpicLoading = function(show) {
        const spinner = document.getElementById('epic-loading-spinner');
        if (spinner) {
            spinner.style.display = show ? 'block' : 'none';
        }
    };

    // ============================================
    // LAZY LOADING PARA IMÁGENES
    // ============================================
    function initLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.classList.add('loaded');
                            observer.unobserve(img);
                        }
                    }
                });
            }, {
                rootMargin: '50px'
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initLazyLoading);
    } else {
        initLazyLoading();
    }

    // ============================================
    // DEBOUNCE PARA EVENTOS PESADOS
    // ============================================
    function debounce(func, wait) {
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

    // Optimizar eventos de scroll
    const optimizedScrollHandler = debounce(() => {
        // Aquí puedes agregar efectos de scroll si los necesitas
    }, 100);

    window.addEventListener('scroll', optimizedScrollHandler, { passive: true });

    // ============================================
    // PREVENIR RE-FLOWS INNECESARIOS
    // ============================================
    let rafId = null;
    const batchedUpdates = [];

    function batchUpdate(callback) {
        batchedUpdates.push(callback);
        if (!rafId) {
            rafId = requestAnimationFrame(() => {
                batchedUpdates.forEach(cb => cb());
                batchedUpdates.length = 0;
                rafId = null;
            });
        }
    }

    // Exponer función globalmente
    window.batchEpicUpdate = batchUpdate;

})();

