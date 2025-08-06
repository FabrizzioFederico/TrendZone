document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.querySelector('.js-carousel');
    const container = document.querySelector('.js-carousel-container');
    let animationId;
    let speed = 1; // Píxeles por frame (ajusta para más rápido/lento)
    let position = 0;
    let isPaused = false;

    // Clonamos los elementos para efecto infinito
    const items = carousel.querySelectorAll('img');
    items.forEach(item => {
        const clone = item.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        carousel.appendChild(clone);
    });

    function animate() {
        if (!isPaused) {
            position -= speed;

            // Reiniciamos la posición cuando llega al final
            if (position <= -carousel.scrollWidth / 2) {
                position = 0;
            }

            carousel.style.transform = `translateX(${position}px)`;
        }

        animationId = requestAnimationFrame(animate);
    }

    // Iniciamos la animación
    animate();

    // Pausa al hacer hover
    container.addEventListener('mouseenter', () => {
        isPaused = true;
    });

    container.addEventListener('mouseleave', () => {
        isPaused = false;
    });

    // Limpieza al salir de la página
    window.addEventListener('beforeunload', () => {
        cancelAnimationFrame(animationId);
    });
});