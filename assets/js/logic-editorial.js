/**
 * Logic: Editorial Layout (Sticky & Scroll)
 */
document.addEventListener('DOMContentLoaded', () => {
    const links = document.querySelectorAll('.cat-link');
    const images = document.querySelectorAll('.ed-img-item');
    const scrollContainer = document.querySelector('.ed-scroll');

    if (!links.length || !images.length) return;

    // 1. Click to Scroll
    links.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = link.getAttribute('data-target');
            const targetEl = document.getElementById(targetId);

            if (targetEl) {
                // If using Lenis, we might need to use lenis.scrollTo(targetEl)
                // But for now, let's try native scrollIntoView
                targetEl.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // 2. Scroll Spy (Highlight active link)
    // Using IntersectionObserver for better performance than scroll event
    const observerOptions = {
        root: null, // viewport
        rootMargin: '-50% 0px -50% 0px', // Trigger when element is in the middle of viewport
        threshold: 0
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Remove active class from all links
                links.forEach(l => {
                    l.classList.remove('text-white', 'italic', 'translate-x-5');
                    l.classList.add('text-[#444]');
                });

                // Add active class to corresponding link
                const activeId = entry.target.id;
                const activeLink = document.querySelector(`.cat-link[data-target="${activeId}"]`);

                if (activeLink) {
                    activeLink.classList.remove('text-[#444]');
                    activeLink.classList.add('text-white', 'italic', 'translate-x-5');
                }
            }
        });
    }, observerOptions);

    images.forEach(img => observer.observe(img));
});
