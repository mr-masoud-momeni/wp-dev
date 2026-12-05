<div class="top-header">
    <div class="header-container">
        <div class="wrapper d-flex align-items-center justify-content-between gap-3 py-3">
            <div class="d-flex align-items-center gap-3 flex-grow-1">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="header-logo text-decoration-none">
                    <img src="https://www.digikala.com/statics/img/svg/logo.svg" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                </a>

                <div class="search-box">
                    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                        <input
                            type="search"
                            name="s"
                            value="<?php echo esc_attr(get_search_query()); ?>"
                            class="form-control search-input"
                            placeholder="جستجو در فروشگاه..."
                            aria-label="جستجو در فروشگاه"
                        >
                    </form>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <button class="btn icon-btn" type="button" aria-label="اعلان‌ها">
                    <i class="bi bi-bell fs-5" aria-hidden="true"></i>
                </button>

                <?php if (is_user_logged_in()) : ?>
                    <a href="<?php echo esc_url(get_edit_profile_url(get_current_user_id())); ?>"
                        class="btn login-btn d-flex align-items-center gap-2">
                        <i class="bi bi-person" aria-hidden="true"></i>
                        <span>حساب کاربری</span>
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url(site_url('/auth')); ?>"
                        class="btn login-btn d-flex align-items-center gap-2">
                        <i class="bi bi-person" aria-hidden="true"></i>
                        <span>ورود | ثبت‌نام</span>
                    </a>
                <?php endif; ?>

                <?php if (function_exists('wc_get_cart_url') && function_exists('WC')) : ?>
                    <?php $cart = WC() ? WC()->cart : null; ?>
                    <a href="<?php echo esc_url(wc_get_cart_url()); ?>"
                       class="btn icon-btn position-relative"
                       aria-label="سبد خرید">
                        <i class="bi bi-cart3 fs-5" aria-hidden="true"></i>
                        <span id="octo-cart-count" class="cart-count">
                            <?php echo $cart ? esc_html($cart->get_cart_contents_count()) : '0'; ?>
                        </span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
