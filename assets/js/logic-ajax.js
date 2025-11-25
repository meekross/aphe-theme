/**
 * Logic: AJAX Add to Cart & UI Updates
 */
jQuery(document).ready(function ($) {

    // 1. Update Cart Count in Header
    $(document.body).on('added_to_cart', function (event, fragments, cart_hash, $button) {
        // Update the "Bag (X)" text
        // We assume the fragment returns the updated count or we parse it
        // Standard Woo fragments usually update specific classes. 
        // Since we have a custom "Bag (0)" text, we might need to fetch the count or rely on a fragment refresh.

        // For now, let's trigger a visual feedback on the button
        if ($button && $button.length) {
            const originalText = $button.text();
            $button.text('Added').addClass('bg-gold border-gold text-black');

            setTimeout(() => {
                $button.text(originalText).removeClass('bg-gold border-gold text-black');
            }, 3000);
        }
    });

    // 2. Update Cart Count (Custom implementation if fragments don't catch our specific DOM structure)
    // WooCommerce updates elements with class .cart-contents by default if configured.
    // In header.php we have: Bag (<?php echo ... ?>)
    // We should wrap the count in a span with a specific class to let Woo update it or do it manually.

    // Let's assume we update the header.php to have <span class="cart-count">0</span>
});
