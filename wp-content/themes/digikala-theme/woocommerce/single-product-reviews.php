<?php
defined('ABSPATH') || exit;

global $product;

if ( ! comments_open() ) {
    return;
}
?>

<section id="reviews" class="product-section">

    <div class="product-section-header">

        <h2><?php esc_html_e('دیدگاه‌ها', 'digikala-theme'); ?></h2>

        <span class="review-count">
            <?php
            printf(
                esc_html__('%s دیدگاه', 'digikala-theme'),
                $product->get_review_count()
            );
            ?>
        </span>

    </div>

    <?php if ( have_comments() ) : ?>

        <ol class="product-review-list">

            <?php
            wp_list_comments([
                'callback' => 'woocommerce_comments',
                'style'    => 'ol',
            ]);
            ?>

        </ol>

    <?php endif; ?>

    <div class="review-form-wrapper">

        <?php
        if ( is_user_logged_in() ) {

            comment_form();

        } else {
            ?>

            <div class="review-login-box">

                <p><?php esc_html_e('برای ثبت دیدگاه، ابتدا وارد حساب کاربری خود شوید.', 'digikala-theme'); ?></p>

                <a href="<?php echo esc_url( wp_login_url( get_permalink() ) ); ?>" class="btn btn-danger">

                    <?php esc_html_e('ورود', 'digikala-theme'); ?>

                </a>

            </div>

            <?php
        }
        ?>

    </div>

</section>