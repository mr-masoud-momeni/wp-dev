<!-- BOTTOM NAV -->
<nav class="bottom-nav" aria-label="<?php esc_attr_e('Main navigation', 'octo'); ?>">
    <div class="header-container">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <?php
            wp_nav_menu([
                'theme_location' => 'main-menu',
                'container'      => false,
                'menu_class'     => 'nav gap-4',
                'fallback_cb'    => false,
                'walker'         => class_exists('Octo_Mega_Menu_Walker')
                    ? new Octo_Mega_Menu_Walker()
                    : '',
            ]);
            ?>

            <button class="location-btn d-flex align-items-center gap-2 my-1" type="button">
                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                <span>انتخاب آدرس</span>
            </button>
        </div>
    </div>
</nav>
