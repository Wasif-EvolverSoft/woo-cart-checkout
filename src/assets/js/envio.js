 jQuery(document).ready(function ($) {
     // Ensure all forms are hidden initially
     $('.address-form').hide();

     // Handle shipping selection
     $(document).on('change', 'input[name="shipping_method"]', function () {
         const selected = $(this).attr('data-method');

         // Slide up all forms
         $('.address-form').stop(true, true).slideUp(200);

         // Show the matching one
         const target = $('.address-form[data-method="' + selected + '"]');
         if (target.length) {
             target.stop(true, true).slideDown(250);
         }

         // Visual highlight (optional but nice)
         $('.shipping-choice').closest('.dc\\:p-4').removeClass('dc:border-[#017DB0]');
         $(this).closest('.dc\\:p-4').addClass('dc:border-[#017DB0]');
     });
 });