document.addEventListener('DOMContentLoaded', function () {
    // Reveal Animation
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, { threshold: 0.1 });
    document.querySelectorAll('.reveal-container').forEach(el => observer.observe(el));

    // Parallax Effect
    const parallaxImages = document.querySelectorAll('.parallax-img');
    window.addEventListener('scroll', () => {
        const windowHeight = window.innerHeight;
        parallaxImages.forEach(img => {
            const container = img.closest('section') || img.parentElement;
            if (container) {
                const rect = container.getBoundingClientRect();
                if (rect.top < windowHeight && rect.bottom > 0) {
                    const speed = 0.08;
                    const offset = (rect.top - (windowHeight / 2)) * speed;
                    img.style.transform = `translateY(${offset}px)`;
                }
            }
        });
    });
});
