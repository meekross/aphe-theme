/**
 * Logic: Cursor Physics & Spotlight
 */
document.addEventListener('DOMContentLoaded', () => {
    const dot = document.querySelector('.cursor-dot');
    const spotlight = document.querySelector('.spotlight-layer');
    
    let mouse = { x: window.innerWidth / 2, y: window.innerHeight / 2 };
    let dotPos = { x: window.innerWidth / 2, y: window.innerHeight / 2 };

    // Track Mouse
    document.addEventListener('mousemove', (e) => {
        mouse.x = e.clientX;
        mouse.y = e.clientY;

        // Update Spotlight Instantly
        if (spotlight) {
            spotlight.style.setProperty('--x', mouse.x + 'px');
            spotlight.style.setProperty('--y', mouse.y + 'px');
        }
    });

    // Smooth Cursor Animation Loop
    function animate() {
        dotPos.x += (mouse.x - dotPos.x) * 0.2;
        dotPos.y += (mouse.y - dotPos.y) * 0.2;

        if (dot) {
            dot.style.left = dotPos.x + 'px';
            dot.style.top = dotPos.y + 'px';
        }

        requestAnimationFrame(animate);
    }
    animate();

    // Hover Effects
    const addHover = () => dot.classList.add('!scale-[5]', '!bg-transparent', '!border', '!border-gold');
    const removeHover = () => dot.classList.remove('!scale-[5]', '!bg-transparent', '!border', '!border-gold');

    // Add triggers to interactive elements
    const triggers = document.querySelectorAll('a, button, .hover-trigger, input, select, textarea, .cat-link, .card-product');
    triggers.forEach(el => {
        el.addEventListener('mouseenter', addHover);
        el.addEventListener('mouseleave', removeHover);
    });
});
