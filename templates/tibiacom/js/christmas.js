/**
 * Decoraciones Navideñas para MyAAC
 * Agrega estrellas, luces y efectos navideños
 */
(function() {
    'use strict';
    
    // Crear barra épica sangrienta con texto animado
    function createChristmasLights() {
        var lights = document.createElement('div');
        lights.className = 'christmas-lights';
        
        // Crear texto animado épico
        var text = document.createElement('div');
        text.className = 'christmas-lights-text';
        text.innerHTML = '⚔ THALORIA-GLOBAL ⚔';
        lights.appendChild(text);
        
        // Crear múltiples copias del texto para efecto continuo
        var text2 = document.createElement('div');
        text2.className = 'christmas-lights-text';
        text2.innerHTML = '⚔ THALORIA-GLOBAL ⚔';
        text2.style.animationDelay = '9s'; // Mitad de la duración para continuidad
        lights.appendChild(text2);
        
        document.body.insertBefore(lights, document.body.firstChild);
    }
    
    // Crear estrellas navideñas flotantes
    function createStars() {
        var starCount = 15;
        var stars = [];
        
        for (var i = 0; i < starCount; i++) {
            setTimeout(function() {
                var star = document.createElement('div');
                star.className = 'christmas-star';
                star.innerHTML = '⭐';
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 50 + '%';
                star.style.animationDelay = Math.random() * 2 + 's';
                star.style.fontSize = (15 + Math.random() * 15) + 'px';
                document.body.appendChild(star);
                stars.push(star);
            }, i * 200);
        }
    }
    
    // Crear copos de nieve adicionales con emojis
    function createEmojiSnowflakes() {
        var emojiFlakes = ['❄', '❅', '❆', '✻', '✼'];
        var flakeCount = 30;
        
        for (var i = 0; i < flakeCount; i++) {
            setTimeout(function() {
                var flake = document.createElement('div');
                flake.className = 'snowflake';
                flake.innerHTML = emojiFlakes[Math.floor(Math.random() * emojiFlakes.length)];
                flake.style.left = Math.random() * 100 + '%';
                flake.style.setProperty('--drift', (Math.random() * 200 - 100) + 'px');
                flake.style.animationDuration = (5 + Math.random() * 10) + 's';
                flake.style.animationDelay = Math.random() * 5 + 's';
                flake.style.fontSize = (10 + Math.random() * 15) + 'px';
                document.body.appendChild(flake);
                
                // Remover después de la animación
                setTimeout(function() {
                    if (flake.parentNode) {
                        flake.parentNode.removeChild(flake);
                    }
                }, 15000);
            }, i * 300);
        }
        
        // Continuar creando copos
        setInterval(function() {
            if (document.querySelectorAll('.snowflake').length < flakeCount) {
                var flake = document.createElement('div');
                flake.className = 'snowflake';
                flake.innerHTML = emojiFlakes[Math.floor(Math.random() * emojiFlakes.length)];
                flake.style.left = Math.random() * 100 + '%';
                flake.style.setProperty('--drift', (Math.random() * 200 - 100) + 'px');
                flake.style.animationDuration = (5 + Math.random() * 10) + 's';
                flake.style.fontSize = (10 + Math.random() * 15) + 'px';
                document.body.appendChild(flake);
                
                setTimeout(function() {
                    if (flake.parentNode) {
                        flake.parentNode.removeChild(flake);
                    }
                }, 15000);
            }
        }, 2000);
    }
    
    // Agregar decoraciones a elementos específicos
    function addChristmasDecorations() {
        // Agregar emoji navideño a títulos
        var titles = document.querySelectorAll('.Title, .BorderTitleText');
        titles.forEach(function(title) {
            if (!title.dataset.christmasAdded) {
                title.style.position = 'relative';
                title.dataset.christmasAdded = 'true';
            }
        });
        
        // Agregar efecto a botones
        var buttons = document.querySelectorAll('.MediumButtonBackground, .Button');
        buttons.forEach(function(button) {
            button.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.3s ease';
            });
        });
    }
    
    // Mensaje navideño opcional (se puede activar)
    function showChristmasMessage() {
        // Descomentar para mostrar mensaje navideño
        /*
        var message = document.createElement('div');
        message.className = 'christmas-message';
        message.innerHTML = '<div>🎄 ¡Feliz Navidad! 🎄</div><div style="font-size: 12px; margin-top: 5px;">Disfruta de nuestro servidor</div>';
        message.style.display = 'block';
        document.body.appendChild(message);
        
        // Ocultar después de 10 segundos
        setTimeout(function() {
            message.style.opacity = '0';
            message.style.transition = 'opacity 1s';
            setTimeout(function() {
                if (message.parentNode) {
                    message.parentNode.removeChild(message);
                }
            }, 1000);
        }, 10000);
        */
    }
    
    // Efecto de parpadeo en elementos navideños
    function addTwinkleEffect() {
        var twinkleElements = document.querySelectorAll('.InfoBar, .Title');
        twinkleElements.forEach(function(el) {
            el.style.animation = 'twinkle 3s ease-in-out infinite';
        });
    }
    
    // Inicializar todas las decoraciones
    function initChristmas() {
        createChristmasLights();
        createStars();
        createEmojiSnowflakes();
        addChristmasDecorations();
        addTwinkleEffect();
        // showChristmasMessage(); // Descomentar para mostrar mensaje
    }
    
    // Esperar a que el DOM esté listo
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initChristmas);
    } else {
        initChristmas();
    }
    
    // Reiniciar estrellas periódicamente
    setInterval(function() {
        var stars = document.querySelectorAll('.christmas-star');
        if (stars.length < 10) {
            createStars();
        }
    }, 30000);
    
})();

