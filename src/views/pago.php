<?php

use WooCartCheckout\core\Helper;
?>

<main class="dc:w-full dc:mx-auto dc:py-6">
    <?= Helper::render_breadcrumb($step); ?>

    <div class="dc:bg-white">
        <div>
            <?= Helper::render_progress($step) ?>
        </div>
        <div></div>
    </div>
</main>