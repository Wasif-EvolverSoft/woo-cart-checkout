<?php

use WooCartCheckout\Core\Helper;

if (! function_exists('WC')) return;
$cart = WC()->cart;
?>

<main class="dc:w-full dc:mx-auto dc:py-8 dc:px-6 dc:lg:px-12">
    <?= Helper::render_breadcrumb($step); ?>

    <form action="<?= esc_url(admin_url('admin-post.php')); ?>" method="POST">
        <input type="hidden" name="action" value="save_shipping_selection">
        <?php wp_nonce_field('save_shipping_selection_action', 'save_shipping_selection_nonce'); ?>
        <div class="dc:flex dc:flex-col dc:gap-10 dc:rounded-lg dc:mt-6 dc:lg:flex-row">
            <div class="dc:w-full dc:bg-white dc:lg:w-[80%] dc:rounded-lg">
                <?= Helper::render_progress($step); ?>

                <div class="dc:mt-4 dc:mb-4 dc:divide-y" id="shipping-container">
                    <!-- ✅ Local Pickup -->
                    <div class="dc:p-4 dc:space-y-4 dc:border-t dc:border-b dc:border-gray-200">
                        <div class="dc:pt-4 dc:pb-2">
                            <label class="dc:flex dc:items-start dc:gap-3 dc:w-full dc:cursor-pointer">
                                <input type="radio"
                                    class="shipping-choice dc:mt-1"
                                    name="shipping_method"
                                    value="pickup"
                                    data-method="pickup" />
                                <div class="dc:flex-1 dc:flex dc:flex-col dc:gap-1">
                                    <div class="dc:flex dc:items-center dc:justify-between">
                                        <div class="dc:text-[#1E1E1E] dc:font-semibold">Retiro gratis en bodega</div>
                                        <div class="dc:text-[#1E1E1E] dc:font-medium">Gratis</div>
                                    </div>
                                    <div class="dc:text-sm dc:text-[#555]">
                                        Av. Eduardo Frei Montalva #1495, Independencia, Santiago.<br>
                                        Horario: lunes a viernes, de 9:30 a 17:00 hs y sábados de 10:00 a 12:00 hs.
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- ✅ BlueExpress -->
                    <div class="dc:p-4 dc:space-y-4 dc:border-b dc:border-gray-200">
                        <div class="dc:pt-4 dc:pb-2">
                            <label class="dc:flex dc:items-start dc:gap-3 dc:w-full dc:cursor-pointer">
                                <input type="radio"
                                    class="shipping-choice dc:mt-1"
                                    name="shipping_method"
                                    value="blueexpress"
                                    data-method="blueexpress" />
                                <div class="dc:flex-1 dc:flex dc:flex-col dc:gap-1">
                                    <div class="dc:flex dc:items-center dc:justify-between">
                                        <div class="dc:text-[#1E1E1E] dc:font-semibold  dc:gap-2">
                                            <img src="<?= Helper::asset('icon/bluexpress.svg'); ?>" alt="Blue Express" class="dc:h-5">
                                            <p class="dc:text-sm dc:text-[#4B4F58]">Llega el día Jueves 29 de Mayo</p>
                                        </div>
                                        <div class="dc:text-[#1E1E1E] dc:font-medium">El envío se calculará al finalizar la compra.</div>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <!-- Address Form for BlueExpress -->
                        <div class="address-form dc:bg-[#F8F8F8] dc:w-full dc:p-5 dc:rounded-lg hidden-address" data-method="blueexpress">
                            <div class="dc:w-full dc:flex dc:flex-col">
                                <label class="dc:mb-2" for="blue_city">Ciudad*</label>
                                <input type="text" id="blue_city" name="blue_city" class="dc:w-full dc:bg-white dc:p-2 dc:mb-4 dc:rounded-lg">
                            </div>
                            <div class="dc:w-full dc:flex dc:flex-col">
                                <label class="dc:mb-2" for="blue_comuna">Comunas*</label>
                                <input type="text" id="blue_comuna" name="blue_comuna" class="dc:w-full dc:bg-white dc:p-2 dc:mb-4 dc:rounded-lg">
                            </div>
                            <div class="dc:w-full dc:flex dc:flex-col">
                                <label class="dc:mb-2" for="blue_address">Dirección de la calle*</label>
                                <input type="text" id="blue_address" name="blue_address" class="dc:w-full dc:bg-white dc:p-2 dc:mb-4 dc:rounded-lg" placeholder="Nombre de la casa y nombre de la calle">
                            </div>
                            <div class="dc:w-full dc:flex dc:flex-col">
                                <label class="dc:mb-2" for="blue_apartment">Apartamento, habitación, escalera, etc.</label>
                                <input type="text" id="blue_apartment" name="blue_apartment" class="dc:w-full dc:bg-white dc:p-2 dc:mb-4 dc:rounded-lg" placeholder="Número de apartamento, habitación, etc.">
                            </div>
                        </div>
                    </div>

                    <!-- ✅ Starken -->
                    <div class="dc:p-4 dc:space-y-4">
                        <div class="dc:pt-4 dc:pb-2">
                            <label class="dc:flex dc:items-start dc:gap-3 dc:w-full dc:cursor-pointer">
                                <input type="radio"
                                    class="shipping-choice dc:mt-1"
                                    name="shipping_method"
                                    value="starken"
                                    data-method="starken" />
                                <div class="dc:flex-1 dc:flex dc:flex-col dc:gap-1">
                                    <div class="dc:flex dc:items-center dc:justify-between">
                                        <div class="dc:text-[#1E1E1E] dc:font-semibold  dc:gap-2">
                                            <img src="<?= Helper::asset('icon/starken.svg'); ?>" alt="Starken" class="dc:h-5">
                                            <p class="dc:text-sm dc:text-[#4B4F58]">Llega el día Jueves 29 de Mayo</p>
                                        </div>
                                        <div class="dc:text-[#1E1E1E] dc:font-medium">El envío se calculará al finalizar la compra.</div>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <!-- Address Form for Starken -->
                        <div class="address-form dc:bg-[#F8F8F8] dc:w-full dc:p-5 dc:rounded-lg hidden-address" data-method="starken">
                            <div class="dc:w-full dc:flex dc:flex-col">
                                <label class="dc:mb-2" for="starken_city">Ciudad*</label>
                                <input type="text" id="starken_city" name="starken_city" class="dc:w-full dc:bg-white dc:p-2 dc:mb-4 dc:rounded-lg">
                            </div>
                            <div class="dc:w-full dc:flex dc:flex-col">
                                <label class="dc:mb-2" for="starken_comuna">Comunas*</label>
                                <input type="text" id="starken_comuna" name="starken_comuna" class="dc:w-full dc:bg-white dc:p-2 dc:mb-4 dc:rounded-lg">
                            </div>
                            <div class="dc:w-full dc:flex dc:flex-col">
                                <label class="dc:mb-2" for="starken_address">Dirección de la calle*</label>
                                <input type="text" id="starken_address" name="starken_address" class="dc:w-full dc:bg-white dc:p-2 dc:mb-4 dc:rounded-lg" placeholder="Nombre de la casa y nombre de la calle">
                            </div>
                            <div class="dc:w-full dc:flex dc:flex-col">
                                <label class="dc:mb-2" for="starken_apartment">Apartamento, habitación, escalera, etc.</label>
                                <input type="text" id="starken_apartment" name="starken_apartment" class="dc:w-full dc:bg-white dc:p-2 dc:mb-4 dc:rounded-lg" placeholder="Número de apartamento, habitación, etc.">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?= Helper::render_summary($cart, $step); ?>
        </div>
    </form>
</main>