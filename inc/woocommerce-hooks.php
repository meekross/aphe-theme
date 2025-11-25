<?php
/**
 * WooCommerce Hooks & Filters
 *
 * @package aphe
 */

/**
 * Inject Size Guide Button after Add to Cart
 */
function aphe_inject_size_guide_button() {
    get_template_part( 'parts/buttons/btn-size-guide' );
}
add_action( 'woocommerce_single_product_summary', 'aphe_inject_size_guide_button', 35 ); // After add to cart (30)

/**
 * Remove Default WooCommerce Styles (Optional - based on "No Plugins" / Custom CSS plan)
 * Uncomment if you want to strip all Woo styles
 */
/**
 * Inject Product Specs (Sidebar)
 */
function aphe_inject_product_specs() {
    get_template_part( 'parts/sections/product-specs' );
}
add_action( 'woocommerce_single_product_summary', 'aphe_inject_product_specs', 45 ); // After meta (40)
