<div class="breadcrumb dc:flex dc:items-center dc:gap-2 dc:text-[#4B4F58] dc:py-2">
    <span class="dc:cursor-pointer" onclick="window.history.back()">Volver</span>
    <span>|</span>
    <span><a class="dc:text-[#4B4F58]" href="<?php echo esc_url(home_url()); ?>">Inicio</a></span>
    <span><img class="dc:w-full" src="<?php echo $svg ?>" /></span>
    <span class="dc:font-bold tw-text-black">
        <?php echo esc_html($label); ?>
    </span>
</div>

<div class="dc:my-2">
    <?php wc_print_notices(); ?>
</div>