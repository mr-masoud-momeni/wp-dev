jQuery(function ($) {
    'use strict';

    $(document).on('submit.octoCart', 'form.cart', function (event) {
        const form = $(this);
        const button = form.find('.single_add_to_cart_button');

        // Grouped products submit multiple product quantities and must keep
        // WooCommerce's native form handling.
        if (form.hasClass('grouped_form')) {
            return;
        }

        // Let WooCommerce and the browser handle forms that are not a
        // supported single-product add-to-cart form.
        if (!button.length || button.prop('disabled')) {
            return;
        }

        if (
            typeof wc_add_to_cart_params === 'undefined' ||
            !wc_add_to_cart_params.wc_ajax_url
        ) {
            return;
        }

        event.preventDefault();

        const formData = {};
        $.each(form.serializeArray(), function (_, field) {
            formData[field.name] = field.value;
        });

        const productId =
            form.find('[name="product_id"]').val() ||
            form.find('[name="add-to-cart"]').val() ||
            button.val();

        if (!productId) {
            showOctoToast('شناسه محصول مشخص نیست. صفحه را تازه‌سازی کنید.');
            return;
        }

        formData.product_id = productId;
        formData.quantity = form.find('[name="quantity"]').val() || 1;

        button.prop('disabled', true).addClass('loading');

        const ajaxUrl = wc_add_to_cart_params.wc_ajax_url
            .toString()
            .replace('%%endpoint%%', 'add_to_cart');

        $.ajax({
            type: 'POST',
            url: ajaxUrl,
            data: formData,
            success: function (response) {
                if (!response || response.error) {
                    showOctoToast('افزودن محصول به سبد خرید انجام نشد.');
                    return;
                }

                $(document.body).trigger('added_to_cart', [
                    response.fragments || {},
                    response.cart_hash || '',
                    button
                ]);

                $.post(octoCart.ajaxUrl, {
                    action: 'octo_get_cart_count'
                })
                    .done(function (cartResponse) {
                        if (cartResponse && cartResponse.success) {
                            $('#octo-cart-count').text(
                                cartResponse.data.cart_count
                            );
                        }

                        showOctoToast('محصول به سبد خرید اضافه شد.');
                    })
                    .fail(function () {
                        // The add-to-cart request succeeded; a failed count
                        // refresh must not report the purchase as failed.
                        showOctoToast('محصول به سبد خرید اضافه شد.');
                    });
            },
            error: function () {
                showOctoToast('ارتباط با سرور برقرار نشد. دوباره تلاش کنید.');
            },
            complete: function () {
                button.prop('disabled', false).removeClass('loading');
            }
        });
    });

    function showOctoToast(message) {
        let toast = $('#octo-cart-toast');

        if (!toast.length) {
            toast = $(`
                <div
                    id="octo-cart-toast"
                    class="toast position-fixed bottom-0 end-0 m-4"
                    role="status"
                    aria-live="polite"
                    aria-atomic="true"
                    style="z-index:9999;"
                >
                    <div class="toast-body">
                        <i class="bi bi-info-circle me-2" aria-hidden="true"></i>
                        <span class="toast-message"></span>
                    </div>
                </div>
            `);

            $('body').append(toast);
        }

        toast.find('.toast-message').text(message);

        if (window.bootstrap && bootstrap.Toast) {
            bootstrap.Toast.getOrCreateInstance(toast[0], {
                delay: 3000
            }).show();
        } else {
            toast.addClass('show');
        }
    }
});
