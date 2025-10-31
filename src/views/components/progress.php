<?php

use WooCartCheckout\core\Helper;

$activeColor = "#BF9A06";
$step = isset($label) ? ucfirst($label) : ''; // ensure $step is available
?>

<div class="progress-steps dc:flex dc:items-center dc:justify-between dc:px-12 dc:py-8 dc:gap-4">
    <!-- 🛒 Step 1: Carrito -->
    <div class="step_1 dc:flex dc:flex-col dc:items-center dc:justify-center dc:gap-0">
        <div class="stack_icon">
            <img 
                src="<?= esc_url( Helper::asset('icon/carrito' . ($step === 'Carrito' ? '-active' : '') . '.svg') ); ?>" 
                alt="Carrito Icon">
        </div>
        <h2 class="dc:p-0 dc:text-sm" 
            style="color: <?= $step === 'Carrito' ? $activeColor : '#69727D'; ?>">
            Carrito
        </h2>
    </div>

    <div class="dc:w-full dc:border-b dc:border-[#69727D] dc:mb-4"></div>

    <!-- 🚚 Step 2: Envío -->
    <div class="step_2 dc:flex dc:flex-col dc:items-center dc:justify-center dc:gap-0">
        <div class="stack_icon">
            <img 
                src="<?= esc_url( Helper::asset('icon/envio' . ($step === 'Envío' ? '-active' : '') . '.svg') ); ?>" 
                alt="Envío Icon">
        </div>
        <h2 class="dc:p-0 dc:text-sm"
            style="color: <?= $step === 'Envío' ? $activeColor : '#69727D'; ?>">
            Envío
        </h2>
    </div>

    <div class="dc:w-full dc:border-b dc:border-[#69727D] dc:mb-4"></div>

    <!-- 💳 Step 3: Pago -->
    <div class="step_3 dc:flex dc:flex-col dc:items-center dc:justify-center dc:gap-0">
        <div class="stack_icon">
            <img 
                src="<?= esc_url( Helper::asset('icon/pago' . ($step === 'Pago' ? '-active' : '') . '.svg') ); ?>" 
                alt="Pago Icon">
        </div>
        <h2 class="dc:p-0 dc:text-sm"
            style="color: <?= $step === 'Pago' ? $activeColor : '#69727D'; ?>">
            Pago
        </h2>
    </div>

</div>
