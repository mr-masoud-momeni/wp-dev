(() => {
    'use strict';

    let lastScroll = window.pageYOffset || 0;
    const bottomNav = document.querySelector('.bottom-nav');

    if (bottomNav) {
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset || 0;

            if (currentScroll > lastScroll && currentScroll > 120) {
                bottomNav.classList.add('hide-nav');
            } else {
                bottomNav.classList.remove('hide-nav');
            }

            lastScroll = currentScroll;
        }, { passive: true });
    }

    const megaLinks = document.querySelectorAll('.mega-link');
    const megaPanels = document.querySelectorAll('.mega-panel');

    megaLinks.forEach((link) => {
        const activatePanel = () => {
            const target = link.dataset.target;
            if (!target) return;

            const panel = document.getElementById(target);
            if (!panel) return;

            megaLinks.forEach((item) => item.classList.remove('active'));
            megaPanels.forEach((item) => item.classList.remove('active'));

            link.classList.add('active');
            panel.classList.add('active');
        };

        link.addEventListener('mouseenter', activatePanel);
        link.addEventListener('focus', activatePanel);
    });

    // A banner can have different destinations on mobile and desktop.
    const bannerLinks = document.querySelectorAll('a[data-mobile-href]');

    if (bannerLinks.length) {
        const mobileQuery = window.matchMedia('(max-width: 991px)');

        const syncBannerLinks = () => {
            bannerLinks.forEach((link) => {
                const mobileHref = link.dataset.mobileHref;
                const desktopHref = link.dataset.desktopHref;

                if (mobileQuery.matches && mobileHref) {
                    link.href = mobileHref;
                } else if (desktopHref) {
                    link.href = desktopHref;
                }
            });
        };

        syncBannerLinks();

        if (typeof mobileQuery.addEventListener === 'function') {
            mobileQuery.addEventListener('change', syncBannerLinks);
        } else {
            mobileQuery.addListener(syncBannerLinks);
        }
    }
})();
