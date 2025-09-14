document.addEventListener('DOMContentLoaded', () => {
    // Dynamic greeting
    const greeting = document.getElementById('dynamicGreeting');
    const hour = new Date().getHours();
    greeting.textContent = hour < 12 ? 'Good Morning!' : hour < 18 ? 'Good Afternoon!' : 'Good Evening!';
    
    // Button click animation
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', () => {
            button.classList.add('animate__animated', 'animate__pulse');
            setTimeout(() => {
                button.classList.remove('animate__animated', 'animate__pulse');
            }, 500);
        });
    });

    // Carousel auto-slide and caption animation
    const carouselElement = document.querySelector('#posCarousel');
    if (carouselElement) {
        const carousel = new bootstrap.Carousel(carouselElement, {
            interval: 3000,
            wrap: true
        });

        carouselElement.addEventListener('slide.bs.carousel', (event) => {
            // Remove animation classes from previous caption
            const activeItem = event.relatedTarget;
            const prevItem = document.querySelector('.carousel-item.active');
            
            if(prevItem) {
                const prevCaption = prevItem.querySelector('.carousel-caption');
                if(prevCaption) {
                    prevCaption.querySelector('h2').classList.remove('animate__fadeInDown');
                    prevCaption.querySelector('p').classList.remove('animate__fadeInUp');
                }
            }

            // Add animation classes to current caption elements after a short delay
            setTimeout(() => {
                const currentCaption = activeItem.querySelector('.carousel-caption');
                if (currentCaption) {
                    currentCaption.querySelector('h2').classList.add('animate__animated', 'animate__fadeInDown');
                    currentCaption.querySelector('p').classList.add('animate__animated', 'animate__fadeInUp');
                }
            }, 100);
        });

        // Initialize animation for the first item's caption when the page loads
        const firstCaption = carouselElement.querySelector('.carousel-item.active .carousel-caption');
        if (firstCaption) {
            firstCaption.querySelector('h2').classList.add('animate__animated', 'animate__fadeInDown');
            firstCaption.querySelector('p').classList.add('animate__animated', 'animate__fadeInUp');
        }
    }
});