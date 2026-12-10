/**
 * Efecto de nieve cayendo
 * Similar al efecto de eternal-ot.com
 */
(function() {
    'use strict';
    
    var canvas, ctx;
    var snowflakes = [];
    var animationId;
    var maxFlakes = 150;
    var flakeCount = 0;
    
    // Configuración de copos de nieve navideños
    var config = {
        minSpeed: 0.3,
        maxSpeed: 3.5,
        minSize: 1,
        maxSize: 4,
        color: '#ffffff',
        opacity: 0.9,
        wind: 0.15,
        maxFlakes: 200  // Más copos para efecto navideño
    };
    
    maxFlakes = config.maxFlakes;
    
    function initSnow() {
        // Crear canvas
        canvas = document.createElement('canvas');
        canvas.id = 'snowCanvas';
        canvas.style.position = 'fixed';
        canvas.style.top = '0';
        canvas.style.left = '0';
        canvas.style.width = '100%';
        canvas.style.height = '100%';
        canvas.style.pointerEvents = 'none';
        canvas.style.zIndex = '9999';
        canvas.style.background = 'transparent';
        document.body.appendChild(canvas);
        
        ctx = canvas.getContext('2d');
        
        // Ajustar tamaño del canvas
        resizeCanvas();
        
        // Crear copos de nieve iniciales
        createSnowflakes();
        
        // Iniciar animación
        animate();
        
        // Ajustar canvas cuando cambie el tamaño de la ventana
        window.addEventListener('resize', resizeCanvas);
    }
    
    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    
    function createSnowflakes() {
        snowflakes = [];
        for (var i = 0; i < maxFlakes; i++) {
            snowflakes.push(createSnowflake(true));
        }
    }
    
    function createSnowflake(randomize) {
        return {
            x: randomize ? Math.random() * canvas.width : Math.random() * canvas.width,
            y: randomize ? Math.random() * canvas.height : -10,
            radius: config.minSize + Math.random() * (config.maxSize - config.minSize),
            speed: config.minSpeed + Math.random() * (config.maxSpeed - config.minSpeed),
            windSpeed: (Math.random() - 0.5) * config.wind,
            opacity: 0.5 + Math.random() * (config.opacity - 0.5),
            swing: Math.random() * Math.PI * 2,
            swingSpeed: 0.01 + Math.random() * 0.02
        };
    }
    
    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        // Actualizar y dibujar cada copo
        for (var i = 0; i < snowflakes.length; i++) {
            var flake = snowflakes[i];
            
            // Actualizar posición
            flake.y += flake.speed;
            flake.x += flake.windSpeed + Math.sin(flake.swing) * 0.5;
            flake.swing += flake.swingSpeed;
            
            // Si el copo sale de la pantalla, reiniciarlo arriba
            if (flake.y > canvas.height) {
                snowflakes[i] = createSnowflake(false);
            }
            
            // Si el copo sale por los lados, ajustarlo
            if (flake.x < -10) {
                flake.x = canvas.width + 10;
            } else if (flake.x > canvas.width + 10) {
                flake.x = -10;
            }
            
            // Dibujar copo
            ctx.beginPath();
            ctx.arc(flake.x, flake.y, flake.radius, 0, Math.PI * 2);
            ctx.fillStyle = config.color;
            ctx.globalAlpha = flake.opacity;
            ctx.fill();
            ctx.globalAlpha = 1.0;
        }
        
        animationId = requestAnimationFrame(animate);
    }
    
    // Inicializar cuando el DOM esté listo
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSnow);
    } else {
        initSnow();
    }
    
    // Limpiar cuando se desmonte
    window.addEventListener('beforeunload', function() {
        if (animationId) {
            cancelAnimationFrame(animationId);
        }
        if (canvas && canvas.parentNode) {
            canvas.parentNode.removeChild(canvas);
        }
    });
})();

