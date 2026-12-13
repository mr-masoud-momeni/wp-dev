(() => {
    'use strict';

    const carousels = document.querySelectorAll('.octo-product-carousel');

    carousels.forEach((carousel) => {
        const wrapper = carousel.querySelector('.carousel-products');

        if (!wrapper) return;

        const nextButton = carousel.querySelector('.carousel-arrow.next');
        const prevButton = carousel.querySelector('.carousel-arrow.prev');

        const getScrollAmount = () => {
            const firstCard = wrapper.querySelector('.product-card');
            if (!firstCard) return Math.max(wrapper.clientWidth * 0.8, 220);

            const styles = window.getComputedStyle(wrapper);
            const gap = parseFloat(styles.columnGap || styles.gap) || 0;

            return firstCard.getBoundingClientRect().width + gap;
        };

        if (nextButton) {
            nextButton.addEventListener('click', () => {
                wrapper.scrollBy({ left: getScrollAmount(), behavior: 'smooth' });
            });
        }

        if (prevButton) {
            prevButton.addEventListener('click', () => {
                wrapper.scrollBy({ left: -getScrollAmount(), behavior: 'smooth' });
            });
        }
    });
})();
