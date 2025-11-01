 <?php
 
 
 ?>
 
 
 <aside class="dc:w-full dc:bg-white dc:p-6 dc:rounded-lg dc:shadow-sm dc:flex dc:flex-col dc:gap-4 dc:lg:w-[20%] dc:h-fit">
      <h2 class="dc:text-lg dc:font-semibold dc:text-[#1E1E1E]">Resumen del carrito</h2>

      <div class="dc:flex dc:items-center dc:justify-between dc:text-sm">
          <span>Productos (<span id="cart-count"><?= $cart->get_cart_contents_count(); ?></span>)</span>
          <span id="cart-products-total"><?= wc_price($cart->get_cart_contents_total()); ?></span>
      </div>

      <div class="dc:mt-2">
          <label class="dc:text-sm dc:font-medium">Introducir código de descuento</label>
          <?= do_shortcode('[woocommerce_coupon_form]'); ?>
      </div>

      <div class="dc:mt-4 dc:space-y-1">
          <div class="dc:flex dc:items-center dc:justify-between dc:text-sm">
              <span>Subtotal</span>
              <span id="cart-subtotal"><?= wc_price($cart->get_subtotal()); ?></span>
          </div>
          <div class="dc:flex dc:items-center dc:justify-between dc:font-semibold dc:text-base">
              <span>Total</span>
              <span id="cart-total"><?= wc_price($cart->get_total('edit')); ?></span>
          </div>
      </div>


      <?php if ($page == 'pago'): ?>
          <button class="dc:mt-4 dc:border-0 dc:inline-block dc:w-full dc:text-center dc:bg-[#006B8F] dc:hover:bg-[#005873] dc:text-white dc:py-3 dc:rounded-md dc:font-medium dc:transition" type="submit">
              Continuar compra
          </button>
      <?php elseif ($page == 'checkout_now'): ?>
          <button class="dc:mt-4 dc:border-0 dc:inline-block dc:w-full dc:text-center dc:bg-[#006B8F] dc:hover:bg-[#005873] dc:text-white dc:py-3 dc:rounded-md dc:font-medium dc:transition" type="submit">
              Continuar compra
          </button>
      <?php else: ?>
          <a href="?step=<?php echo $page ?>"
              class="dc:mt-4 dc:inline-block dc:w-full dc:text-center dc:bg-[#006B8F] dc:hover:bg-[#005873] dc:text-white dc:py-3 dc:rounded-md dc:font-medium dc:transition">
              Continuar compra
          </a>
      <?php endif; ?>

  </aside>