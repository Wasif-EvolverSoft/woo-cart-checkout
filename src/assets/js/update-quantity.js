// Quantity update
jQuery(document).ready(function ($) {
    $(document).on('click', '.qty-btn', function (e) {
        e.preventDefault();

        const button = $(this);
        const cartItemKey = button.data('key');
        const action = button.data('cart-action');
        const itemRow = button.closest('.cart-item-row');
        const qtyElement = itemRow.find('.product-qty');

        $.ajax({
            type: 'POST',
            url: wc_add_to_cart_params.ajax_url,
            data: {
                action: 'update_cart_quantity',
                cart_item_key: cartItemKey,
                cart_action: action
            },
            beforeSend: function () {
                itemRow.css('opacity', '0.6').addClass('transition-all duration-300');
            },
            success: function (response) {
                if (response.success) {
                    qtyElement.text(response.data.new_qty);

                    // Animate item price update
                    const priceEl = itemRow.find('.dc\\:text-lg');
                    priceEl.addClass('cart-updated');
                    setTimeout(() => priceEl.removeClass('cart-updated'), 400);

                    // Update totals
                    $('#cart-count').text(response.data.cart_count);
                    $('#cart-products-total').html(response.data.cart_total_html);
                    $('#cart-subtotal').html(response.data.subtotal_html);
                    $('#cart-total').html(response.data.total_html);
                } else {
                    alert(response.data.message || 'Error updating quantity');
                }
            },
            complete: function () {
                itemRow.css('opacity', '1');
            },
            error: function () {
                alert('Error connecting to server');
            }
        });
    });
});