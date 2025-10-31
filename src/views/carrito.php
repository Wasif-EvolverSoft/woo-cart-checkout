<?php

use WooCartCheckout\core\Helper;

// Ensure WooCommerce cart is available
if (! function_exists('WC')) return;

$cart = WC()->cart;
?>

<main class="dc:w-full dc:mx-auto dc:py-8 dc:px-6 dc:lg:px-12">
    <?= Helper::render_breadcrumb($step); ?>

    <div class="dc:flex dc:flex-col  dc:gap-10  dc:rounded-lg  dc:mt-6 dc:lg:flex-row">

        <div class="dc:w-full dc:bg-white dc:lg:w-[80%] dc:rounded-lg">
            <?= Helper::render_progress($step); ?>

            <div class="dc:mt-4 dc:divide-y dc:divide-[#E5E7EB]" id="cart-container">

                <!-- Skeleton Loader -->
                <div id="cart-skeleton" class="dc:space-y-6 dc:px-6">
                    <?php for ($i = 0; $i < 2; $i++): ?>
                        <div class="dc:flex dc:items-center dc:justify-between dc:gap-6 dc:animate-pulse">
                            <div class="dc:w-20  dc:h-20 dc:bg-gray-200 dc:rounded"></div>
                            <div class="dc:flex-1 dc:space-y-2">
                                <div class="dc:w-3/4 dc:h-4 dc:bg-gray-200 dc:rounded"></div>
                                <div class="dc:w-1/2 dc:h-3 dc:bg-gray-200 dc:rounded"></div>
                                <div class="dc:flex dc:gap-2">
                                    <div class="dc:w-8 dc:h-8 dc:bg-gray-200 dc:rounded"></div>
                                    <div class="dc:w-8 dc:h-8 dc:bg-gray-200 dc:rounded"></div>
                                    <div class="dc:w-8 dc:h-8 dc:bg-gray-200 dc:rounded"></div>
                                </div>
                            </div>
                            <div class="dc:w-20 dc:h-4 dc:bg-gray-200 dc:rounded"></div>
                        </div>
                    <?php endfor; ?>
                </div>

                <!-- Dynamic Cart Items -->
                <div id="cart-items" class="dc:hidden">
                    <?php foreach ($cart->get_cart() as $cart_item_key => $cart_item) :
                        $_product = $cart_item['data'];
                        if (! $_product || ! $_product->exists()) continue;
                        $product_id   = $_product->get_id();
                        $thumbnail    = $_product->get_image('woocommerce_thumbnail', ['class' => 'dc:w-full dc:h-full dc:object-contain']);
                        $product_name = $_product->get_name();
                        $price        = wc_price($_product->get_price());
                        $quantity     = $cart_item['quantity'];
                    ?>
                        <div class="cart-item-row dc:w-full dc:border-t dc:border-b dc:border-gray-200 dc:py-4 dc:px-3 sm:py-6 sm:px-6">
                            <div class="dc:flex dc:flex-col dc:sm:flex-row dc:items-start dc:sm:items-center dc:justify-between dc:gap-4">

                                <!-- Product Info Section -->
                                <div class="dc:flex dc:items-start dc:gap-4 dc:w-full dc:sm:w-auto">

                                    <!-- Product Thumbnail -->
                                    <div class="dc:w-20 dc:h-20 dc:shrink-0">
                                        <?= $thumbnail; ?>
                                    </div>

                                    <!-- Product Details -->
                                    <div class="dc:flex-1 dc:flex dc:flex-col dc:gap-1">
                                        <h3 class="dc:text-[#1E1E1E] dc:text-sm dc:font-semibold"><?= esc_html($product_name); ?></h3>
                                        <?php if ($_product->get_attribute('altura')) : ?>
                                            <p class="dc:text-[#555] dc:text-xs"><?= esc_html($_product->get_attribute('altura')); ?></p>
                                        <?php endif; ?>

                                        <!-- Quantity Buttons -->
                                        <div class="dc:flex dc:items-center dc:gap-3 dc:mt-2 dc:border dc:rounded-lg dc:self-start dc:overflow-hidden dc:border-[#69727D]">
                                            <button
                                                class="qty-btn dc:w-8 dc:h-8 dc:flex dc:items-center dc:justify-center dc:rounded-none dc:border-0 dc:text-black dc:hover:bg-[#017DB0] dc:focus:bg-[#017DB0] dc:focus-within:bg-[#017DB0] dc:sm:hover:bg-[#017DB0] dc:sm:focus:bg-[#017DB0] dc:sm:focus-within:bg-[#017DB0] dc:hover:text-white"
                                                data-cart-action="minus"
                                                data-key="<?= esc_attr($cart_item_key); ?>">−</button>

                                            <span class="dc:text-sm dc:font-medium product-qty" data-key="<?= esc_attr($cart_item_key); ?>">
                                                <?= esc_html($quantity); ?>
                                            </span>

                                            <button
                                                class="qty-btn dc:w-8 dc:h-8 dc:flex dc:items-center dc:justify-center dc:rounded-none dc:border-0 dc:text-black dc:hover:bg-[#017DB0] dc:focus:bg-[#017DB0] dc:focus-within:bg-[#017DB0] dc:sm:hover:bg-[#017DB0] dc:sm:focus:bg-[#017DB0] dc:sm:focus-within:bg-[#017DB0] dc:hover:text-white"
                                                data-cart-action="plus"
                                                data-key="<?= esc_attr($cart_item_key); ?>">+</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Price & Remove Section -->
                                <div class="dc:flex dc:flex-row dc:items-center dc:justify-between dc:w-full dc:sm:w-auto dc:mt-3 dc:sm:mt-0">
                                    <div class="dc:flex dc:flex-col dc:items-end dc:w-full dc:sm:w-auto dc:gap-1">
                                        <img
                                            src="<?php echo Helper::asset('icon/trash.svg') ?>"
                                            alt="Remove"
                                            class="remove-item dc:cursor-pointer dc:w-5 dc:h-5 dc:hover:opacity-70"
                                            data-key="<?= esc_attr($cart_item_key); ?>" />
                                        <?php if ($_product->get_regular_price() !== $_product->get_price()) : ?>
                                            <span class="dc:text-[#9CA3AF] dc:line-through dc:text-sm"><?= wc_price($_product->get_regular_price()); ?></span>
                                        <?php endif; ?>
                                        <span class="dc:text-[#1E1E1E] dc:font-semibold dc:text-lg"><?= $price; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>



                    <?php endforeach; ?>
                </div>

            </div>
        </div>

        <?php Helper::render_summary($cart, $step); ?>
    </div>
</main>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Simulate loading delay for skeleton
        const skeleton = document.getElementById('cart-skeleton');
        const cartItems = document.getElementById('cart-items');
        setTimeout(() => {
            skeleton.style.display = 'none';
            cartItems.classList.remove('dc:hidden');
        }, 1000);
    });
</script>