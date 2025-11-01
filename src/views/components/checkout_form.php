       <section class="dc:space-y-6 dc:p-4">
           <h2 class="dc:text-xl dc:font-semibold">Datos de facturación</h2>

           <div class="dc:grid dc:gap-6 dc:grid-cols-1 lg:dc:grid-cols-2">
               <div class="dc:w-full">
                   <label for="billing_first_name" class="dc:block dc:text-sm dc:font-medium dc:mb-1">Nombre*</label>
                   <input type="text" id="billing_first_name" name="billing_first_name" required
                       class="dc:w-full dc:p-2 dc:border dc:border-gray-300 dc:rounded-lg" />
               </div>
               <div class="dc:w-full">
                   <label for="billing_last_name" class="dc:block dc:text-sm dc:font-medium dc:mb-1">Apellidos*</label>
                   <input type="text" id="billing_last_name" name="billing_last_name" required
                       class="dc:w-full dc:p-2 dc:border dc:border-gray-300 dc:rounded-lg" />
               </div>
           </div>

           <div class="dc:w-full">
               <label for="billing_email" class="dc:block dc:text-sm dc:font-medium dc:mb-1">Correo electrónico</label>
               <input type="email" id="billing_email" name="billing_email"
                   class="dc:w-full dc:p-2 dc:border dc:border-gray-300 dc:rounded-lg" />
           </div>

           <div class="dc:w-full">
               <label for="billing_phone" class="dc:block dc:text-sm dc:font-medium dc:mb-1">Teléfono*</label>
               <input type="tel" id="billing_phone" name="billing_phone" required
                   class="dc:w-full dc:p-2 dc:border dc:border-gray-300 dc:rounded-lg" />
           </div>

           <div class="dc:w-full">
               <label for="order_notes" class="dc:block dc:text-sm dc:font-medium dc:mb-1">Notas del pedido</label>
               <textarea id="order_notes" name="order_notes"
                   class="dc:w-full dc:p-2 dc:border dc:border-gray-300 dc:rounded-lg"
                   rows="4" placeholder="Notas del pedido…"></textarea>
           </div>

           <div class="dc:w-full dc:space-y-2 md:dc:flex md:dc:items-center md:dc:gap-4">
               <div class="dc:flex dc:items-center">
                   <input type="checkbox" id="marketing_optin" name="marketing_optin"
                       class="dc:h-4 dc:w-4 dc:border-gray-300 dc:rounded" />
                   <label for="marketing_optin" class="dc:ml-2 dc:text-sm dc:text-gray-700">Quiero recibir ofertas y novedades por email</label>
               </div>
               <div class="dc:flex dc:items-center">
                   <input type="checkbox" id="remember_data" name="remember_data"
                       class="dc:h-4 dc:w-4 dc:border-gray-300 dc:rounded" />
                   <label for="remember_data" class="dc:ml-2 dc:text-sm dc:text-gray-700">Recordar mis datos para próximas compras</label>
               </div>
           </div>

           <div class="dc:w-full">
               <label class="dc:flex dc:items-center">
                   <input type="checkbox" id="terms_agree" name="terms_agree" required
                       class="dc:h-4 dc:w-4 dc:border-gray-300 dc:rounded" />
                   <span class="dc:ml-2 dc:text-sm">He leído y estoy de acuerdo con los <a href="/terms-and-conditions" class="dc:text-[#017DB0] dc:underline">términos y condiciones</a>.*</span>
               </label>
           </div>
       </section>