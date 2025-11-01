<?php

use WooCartCheckout\Core\Helper;

if (! function_exists('WC')) return;
$cart = WC()->cart;
$available_gateways = WC()->payment_gateways()->get_available_payment_gateways();
?>

<main class="dc:w-full dc:mx-auto dc:py-8 dc:px-6 dc:lg:px-12">
    <?= Helper::render_breadcrumb($step); ?>

    <form action="<?= esc_url(admin_url('admin-post.php')); ?>" method="POST">
        <input type="hidden" name="action" value="complete_order">
        <?php wp_nonce_field('complete_order_action', 'complete_order_nonce'); ?>
        <div class="dc:flex dc:flex-col dc:gap-10 dc:rounded-lg dc:mt-6 dc:lg:flex-row">
            <div class="dc:w-full dc:bg-white dc:lg:w-[80%] dc:rounded-lg">
                <?= Helper::render_progress($step); ?>

                <div class="dc:mt-4 dc:mb-4 dc:divide-y" id="payment-container">
                    <?php if (!empty($available_gateways)): ?>
                        <?php foreach ($available_gateways as $gateway_id => $gateway): ?>

                            <div class="dc:p-4 dc:space-y-4 dc:border-b dc:border-gray-200">
                                <label class="dc:flex dc:items-start dc:gap-3 dc:w-full dc:cursor-pointer">
                                    <input type="radio"
                                        name="payment_method"
                                        value="<?= esc_attr($gateway_id) ?>"
                                        class="payment-choice dc:mt-1" />
                                    <div class="dc:flex-1 dc:flex dc:flex-col dc:gap-1">
                                        <div class="dc:flex dc:items-center dc:justify-between">
                                            <div class="dc:text-[#1E1E1E] dc:font-semibold dc:flex dc:items-center dc:gap-2">
                                                <?= esc_html($gateway->get_title()); ?>
                                                <?php if ($gateway_id === 'mercadopago_chile'): ?>
                                                    <img src="<?= Helper::asset('icon/icon-mp.png') ?>" class="dc:w-6" alt="<?= $gateway->get_title(); ?>">
                                                <?php endif; ?>
                                                <?php if ($gateway_id === 'mercadopago_card_chile'): ?>
                                                    <img src="<?= Helper::asset('icon/card.svg') ?>" class="dc:w-6" alt="<?= $gateway->get_title(); ?>">
                                                <?php endif; ?>
                                                <?php if ($gateway_id === 'flow_chile'): ?>
                                                    <img src="<?= Helper::asset('icon/flow.svg') ?>" class="dc:w-18" alt="<?= $gateway->get_title(); ?>">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <?php if (! empty($gateway->get_description())) : ?>
                                            <div class="dc:text-sm dc:text-[#555]">
                                                <?= esc_html($gateway->get_description()); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </label>
                            </div>

                            <?php if ($gateway_id === 'mercadopago_card_chile'): ?>
                                <div id="mercadopago-card-section">
                                    <div class="dc:flex dc:flex-col dc:lg:flex-row dc:gap-16 dc:justify-between dc:bg-[#F8F8F8] dc:p-6">
                                        <!-- Left: Card Input Form -->
                                        <div class="dc:w-full">
                                            <p class="dc:font-semibold dc:text-lg">¿Con qué tarjetas podés pagar?</p>

                                            <div class="dc:mt-4">
                                                <label for="mp_card_number" class="dc:block dc:text-sm dc:mb-1">Número de tarjeta*</label>
                                                <input type="text" id="mp_card_number" name="mp_card_number"
                                                    placeholder="1234 5678 9012 3456"
                                                    class="dc:w-full dc:p-2 dc:rounded-lg dc:border dc:border-gray-300" required>
                                            </div>

                                            <div class="dc:mt-4">
                                                <label for="mp_card_name" class="dc:block dc:text-sm dc:mb-1">Nombre del titular como aparece en la tarjeta*</label>
                                                <input type="text" id="mp_card_name" name="mp_card_name"
                                                    placeholder="TU NOMBRE COMPLETO"
                                                    class="dc:w-full dc:p-2 dc:rounded-lg dc:border dc:border-gray-300" required>
                                            </div>

                                            <div class="dc:flex dc:gap-4 dc:mt-4">
                                                <div class="dc:flex-1">
                                                    <label for="mp_card_expiry" class="dc:block dc:text-sm dc:mb-1">Vencimiento*</label>
                                                    <input type="text" id="mp_card_expiry" name="mp_card_expiry"
                                                        placeholder="MM/AA"
                                                        class="dc:w-full dc:p-2 dc:rounded-lg dc:border dc:border-gray-300" required>
                                                </div>
                                                <div class="dc:flex-1">
                                                    <label for="mp_card_cvc" class="dc:block dc:text-sm dc:mb-1">Código de seguridad*</label>
                                                    <input type="text" id="mp_card_cvc" name="mp_card_cvc"
                                                        placeholder="CVC"
                                                        class="dc:w-full dc:p-2 dc:rounded-lg dc:border dc:border-gray-300" required>
                                                </div>
                                            </div>

                                            <div class="dc:mt-4 dc:text-sm">
                                                <input type="checkbox" id="mp_terms" name="mp_terms" required>
                                                <label for="mp_terms" class="dc:ml-2">Al continuar, aceptas nuestros <a href="/terms-and-conditions" class="dc:text-[#017DB0]">Términos y condiciones</a></label>
                                            </div>

                                        </div>

                                        <!-- Right: Redirect / Saved Cards Section -->
                                        <div class="dc:w-2/4 dc:bg-white dc:p-6 dc:rounded-xs dc:shadow dc:flex dc:items-center dc:justify-center dc:flex-col">
                                            <img src="<?= Helper::asset('icon/MLMP.svg') ?>" alt="">
                                            <p class="dc:text-lg dc:font-semibold">Paga con tarjetas guardadas</p>
                                            <p class=" dc:text-sm dc:text-center dc:text-[#555]">
                                                ¿Tienes una cuenta de Mercado Libre? Usa el mismo e-mail y contraseña para pagar más rápido con Mercado Pago.
                                            </p>
                                            <div class="dc:mt-6">
                                                <a href="#" class="dc:block dc:w-full dc:text-center dc:bg-[#017DB0] dc:border-0 dc:text-white dc:p-3 dc:rounded-lg">
                                                    Pagar con Mercado Pago
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php endif; ?>

                            <?php if ($gateway_id === 'mercadopago_chile'): ?>
                                <div id="mercadopago">
                                    <div class="dc:flex dc:flex-row  dc:gap-16 dc:justify-center dc:bg-[#F8F8F8] dc:p-6">
                                        <div class="dc:bg-white dc:p-5 dc:rounded-lg dc:flex dc:flex-col dc:items-center dc:justify-center">
                                            <h2 class="dc:text-lg dc:text-center">Inicia sesión en Mercado Pago y obtén beneficios</h2>

                                            <div class="dc:flex dc:flex-col dc:gap-4">
                                                <div class="dc:flex dc:items-center dc:gap-4">
                                                    <img src="<?php echo Helper::asset('icon/blue-phone.svg'); ?>" class="dc:w-12" />

                                                    <div class="dc:flex dc:flex-col dc:justify-center">
                                                        <h2 class="dc:m-0 dc:mb-0 dc:text-sm">Ingresa con facilidad</h2>
                                                        <p class="dc:mb-0 dc:m-0 dc:text-xs">Inicia sesión con tu mismo e-mail y contraseña de Mercado Libre</p>
                                                    </div>
                                                </div>
                                                <div class="dc:flex dc:items-center dc:gap-4">
                                                    <img src="<?php echo Helper::asset('icon/blue-wallet.svg'); ?>" class="dc:w-12" />

                                                    <div class="dc:flex dc:flex-col dc:justify-center">
                                                        <h2 class="dc:m-0 dc:mb-0 dc:text-sm">Paga rápido</h2>
                                                        <p class="dc:mb-0 dc:m-0 dc:text-xs">Usa tu dinero disponible o tarjetas guardadas.</p>
                                                    </div>
                                                </div>
                                                <div class="dc:flex dc:items-center dc:gap-4">
                                                    <img src="<?php echo Helper::asset('icon/blue-phone-installments.svg'); ?>" class="dc:w-12" />

                                                    <div class="dc:flex dc:flex-col dc:justify-center">
                                                        <h2 class="dc:m-0 dc:mb-0 dc:text-sm">Accede a cuotas</h2>
                                                        <p class="dc:mb-0 dc:m-0 dc:text-xs">Cuotas sin interés con bancos seleccionados</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <h2 class="dc:text-lg dc:text-center">Medios de pago disponibles</h2>
                                            <img src="<?= Helper::asset('icon/tarjetas.svg') ?>" alt="">

                                            <div class="dc:bg-[#F8F8F8] dc:p-4 dc:w-2xs dc:flex dc:items-center dc:rounded-lg dc:gap-2.5 dc:mt-4">
                                                <img src="<?= Helper::asset('icon/padlock.svg') ?>" alt="">
                                                <p class="dc:text-xs">Al continuar, te llevaremos a Mercado Pago para completar tu compra de forma segura.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($gateway_id === 'flow_chile'): ?>
                                <div id="flowchile">
                                    <div class="dc:bg-[#F8F8F8] dc:p-4 dc:px-10 dc:flex dc:item-center">
                                        <p>Flow: Pagar mediente Flow através de WebPay, ServiPag, Multicaja, OnePay y más.</p>
                                    </div>
                                </div>
                            <?php endif; ?>

                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <?= Helper::render_checkout_form(); ?>


            </div>

            <?= Helper::render_summary($cart, $step); ?>
        </div>
    </form>
</main>



<script>
    jQuery(document).ready(function($) {
        $('#mercadopago-card-section, #flowchile').hide();

        $('input[name="payment_method"]').on('change', function() {
            var sel = $(this).val();

            // Hide all conditional groups and reset required attributes
            $('#mercadopago-card-section').hide().find('input').prop('required', false);
            $('#flowchile').hide().find('input').prop('required', false);

            if (sel === 'mercadopago_card_chile') {
                $('#mercadopago-card-section').slideDown(300)
                    .find('input').prop('required', true);
            }
            if (sel === 'flow_chile') {
                $('#flowchile').slideDown(300)
                    .find('input').prop('required', true);
            }
        });
    });
</script>