/**
 * Efectos ÉPICOS y LEGENDARIOS para Thaloria-Global.com
 * Partículas de sangre, efectos de combate y animaciones épicas
 */
(function() {
    'use strict';
    
    // Partículas de sangre flotantes
    function createBloodParticles() {
        var particleCount = 20;
        var particles = [];
        
        function createParticle() {
            var particle = document.createElement('div');
            particle.className = 'blood-particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.top = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 3 + 's';
            particle.style.animationDuration = (2 + Math.random() * 4) + 's';
            particle.style.width = (3 + Math.random() * 4) + 'px';
            particle.style.height = particle.style.width;
            document.body.appendChild(particle);
            particles.push(particle);
            
            // Remover después de la animación
            setTimeout(function() {
                if (particle.parentNode) {
                    particle.parentNode.removeChild(particle);
                }
            }, 6000);
        }
        
        // Crear partículas iniciales
        for (var i = 0; i < particleCount; i++) {
            setTimeout(createParticle, i * 200);
        }
        
        // Continuar creando partículas
        setInterval(function() {
            if (document.querySelectorAll('.blood-particle').length < particleCount) {
                createParticle();
            }
        }, 3000);
    }
    
    // Efecto épico en el menú al cargar (removido para no interferir)
    function addEpicMenuEffects() {
        // Efectos sutiles sin cambiar el diseño original
    }
    
    // Efecto de combate al hacer hover en elementos del menú
    function addCombatEffects() {
        var menuItems = document.querySelectorAll('.menuitem');
        
        menuItems.forEach(function(item) {
            item.addEventListener('mouseenter', function() {
                // Efecto de sonido visual (partículas)
                createCombatParticles(this);
            });
        });
        
        var submenuItems = document.querySelectorAll('.Submenuitem');
        submenuItems.forEach(function(item) {
            item.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.3s ease';
            });
        });
    }
    
    // Crear partículas de combate
    function createCombatParticles(element) {
        var rect = element.getBoundingClientRect();
        var particleCount = 5;
        
        for (var i = 0; i < particleCount; i++) {
            setTimeout(function() {
                var particle = document.createElement('div');
                particle.style.position = 'fixed';
                particle.style.left = (rect.left + rect.width / 2) + 'px';
                particle.style.top = (rect.top + rect.height / 2) + 'px';
                particle.style.width = '6px';
                particle.style.height = '6px';
                particle.style.background = 'radial-gradient(circle, #ff0000, #8b0000)';
                particle.style.borderRadius = '50%';
                particle.style.pointerEvents = 'none';
                particle.style.zIndex = '10000';
                particle.style.boxShadow = '0 0 10px rgba(255, 0, 0, 0.8)';
                
                var angle = (Math.PI * 2 * i) / particleCount;
                var distance = 30 + Math.random() * 20;
                var duration = 0.5 + Math.random() * 0.3;
                
                document.body.appendChild(particle);
                
                particle.animate([
                    {
                        transform: 'translate(0, 0) scale(1)',
                        opacity: 1
                    },
                    {
                        transform: 'translate(' + 
                            Math.cos(angle) * distance + 'px, ' + 
                            Math.sin(angle) * distance + 'px) scale(0)',
                        opacity: 0
                    }
                ], {
                    duration: duration * 1000,
                    easing: 'ease-out'
                }).onfinish = function() {
                    if (particle.parentNode) {
                        particle.parentNode.removeChild(particle);
                    }
                };
            }, i * 50);
        }
    }
    
    // Efecto épico en títulos
    function addEpicTitleEffects() {
        var titles = document.querySelectorAll('.Title, .BorderTitleText');
        titles.forEach(function(title) {
            title.classList.add('epic-glow');
        });
    }
    
    // Efecto de brillo en botones importantes
    function addEpicButtonEffects() {
        var buttons = document.querySelectorAll('.MediumButtonBackground, .Button, #LoginButton');
        buttons.forEach(function(button) {
            button.addEventListener('mouseenter', function() {
                this.classList.add('epic-pulse');
            });
            button.addEventListener('mouseleave', function() {
                this.classList.remove('epic-pulse');
            });
        });
    }
    
    // Efecto de ondas épicas en clics
    function addEpicClickEffects() {
        document.addEventListener('click', function(e) {
            // Solo en elementos interactivos
            if (e.target.tagName === 'A' || 
                e.target.tagName === 'BUTTON' || 
                e.target.closest('.MenuButton') ||
                e.target.closest('.Submenuitem')) {
                
                var ripple = document.createElement('div');
                ripple.style.position = 'fixed';
                ripple.style.left = e.clientX + 'px';
                ripple.style.top = e.clientY + 'px';
                ripple.style.width = '0px';
                ripple.style.height = '0px';
                ripple.style.borderRadius = '50%';
                ripple.style.background = 'radial-gradient(circle, rgba(255, 0, 0, 0.4), rgba(139, 0, 0, 0.2), transparent)';
                ripple.style.pointerEvents = 'none';
                ripple.style.zIndex = '10000';
                document.body.appendChild(ripple);
                
                ripple.animate([
                    {
                        width: '0px',
                        height: '0px',
                        opacity: 1
                    },
                    {
                        width: '200px',
                        height: '200px',
                        opacity: 0
                    }
                ], {
                    duration: 600,
                    easing: 'ease-out'
                }).onfinish = function() {
                    if (ripple.parentNode) {
                        ripple.parentNode.removeChild(ripple);
                    }
                };
            }
        });
    }
    
    // Efecto épico en scroll (removido para no interferir)
    function addEpicScrollEffects() {
        // Sin efectos de scroll que puedan interferir
    }
    
    // Agregar efectos épicos a elementos específicos del menú
    function enhanceMenuItems() {
        // Agregar efectos especiales a elementos activos
        var activeItems = document.querySelectorAll('.Submenuitem[style*="color: white"], #submenu_news, #submenu_account');
        activeItems.forEach(function(item) {
            item.style.position = 'relative';
            item.style.background = 'linear-gradient(90deg, rgba(139, 0, 0, 0.3), rgba(255, 0, 0, 0.2))';
            item.style.boxShadow = 'inset 0 0 20px rgba(139, 0, 0, 0.5)';
        });
    }
    
    // Inicializar todos los efectos épicos
    function initEpicEffects() {
        createBloodParticles();
        addEpicMenuEffects();
        addCombatEffects();
        addEpicTitleEffects();
        addEpicButtonEffects();
        addEpicClickEffects();
        addEpicScrollEffects();
        enhanceMenuItems();
        
        // Sin efectos de carga que puedan interferir
    }
    
    // Esperar a que el DOM esté listo
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEpicEffects);
    } else {
        initEpicEffects();
    }
    
    // Reiniciar partículas periódicamente
    setInterval(function() {
        if (document.querySelectorAll('.blood-particle').length < 10) {
            createBloodParticles();
        }
    }, 10000);
    
})();

