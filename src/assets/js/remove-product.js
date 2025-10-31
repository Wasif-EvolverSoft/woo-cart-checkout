jQuery(document).ready(function ($) {

    // Remove product from cart
    $(document).on('click', '.remove-item', function (e) {
        e.preventDefault();

        const cartItemKey = $(this).data('key');
        const itemRow = $(this).closest('.cart-item-row'); // ✅ Safe custom selector

        $.ajax({
            type: 'POST',
            url: wc_add_to_cart_params.ajax_url,
            data: {
                action: 'remove_cart_item',
                cart_item_key: cartItemKey
            },
            beforeSend: function () {
                itemRow.css('opacity', '0.7');
            },
            success: function (response) {
                if (response.success) {
                    // Add animation class
                    itemRow.addClass('cart-removing');

                    // Wait for animation to finish before removing element
                    setTimeout(() => {
                        itemRow.slideUp(200, function () {
                            $(this).remove();
                        });
                    }, 400);

                    // Update summary dynamically
                    $('#cart-count').text(response.data.cart_count);
                    $('#cart-products-total').html(response.data.cart_total_html);
                    $('#cart-subtotal').html(response.data.subtotal_html);
                    $('#cart-total').html(response.data.total_html);
                } else {
                    alert('Error removing item');
                }
            },
            error: function () {
                alert('Error connecting to server');
            }
        });
    });

});
