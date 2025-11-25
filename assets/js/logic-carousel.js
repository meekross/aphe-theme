/**
 * Logic: Swiper Carousel Initialization
 */
document.addEventListener('DOMContentLoaded', () => {
    if (typeof Swiper !== 'undefined') {
        // Generic Swiper Initialization for any element with class .swiper-container-generic
        const genericSwipers = document.querySelectorAll('.swiper-container-generic');

        genericSwipers.forEach(el => {
            new Swiper(el, {
                loop: true,
                slidesPerView: 1,
                spaceBetween: 20,
                grabCursor: true,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    768: {
                        slidesPerView: 2,
                    },
                    1024: {
                        slidesPerView: 3,
                    }
                }
            });
        });

        // Future: Add specific initializers for Product Gallery, Related Products, etc.
    }
});
