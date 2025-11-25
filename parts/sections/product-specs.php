<?php
/**
 * Component: Product Specs (Sidebar)
 */
global $product;
if ( ! $product ) return;

$id = $product->get_id();
$fabric = get_post_meta($id, '_aphe_fabric', true);
$fit = get_post_meta($id, '_aphe_fit', true);
$sku = $product->get_sku();
?>
<div class="product-specs border-t lg:border-t-0 lg:border-l border-border pt-8 lg:pt-0 lg:pl-8 lg:ml-8">
    <h4 class="font-heading text-2xl mb-6 italic text-white">Specifications</h4>
    
    <div class="spec-item mb-6">
        <span class="block font-tech text-[10px] text-text-secondary uppercase tracking-widest mb-2">Fabric Composition</span>
        <span class="block text-sm text-text-primary leading-relaxed"><?php echo esc_html($fabric ? $fabric : 'See label for details'); ?></span>
    </div>

    <div class="spec-item mb-6">
        <span class="block font-tech text-[10px] text-text-secondary uppercase tracking-widest mb-2">Fit Information</span>
        <span class="block text-sm text-text-primary leading-relaxed"><?php echo esc_html($fit ? $fit : 'True to size. Model wears size S.'); ?></span>
    </div>

    <div class="spec-item">
        <span class="block font-tech text-[10px] text-text-secondary uppercase tracking-widest mb-2">Reference</span>
        <span class="block font-tech text-xs text-gold"><?php echo esc_html($sku ? $sku : 'N/A'); ?></span>
    </div>
</div>
