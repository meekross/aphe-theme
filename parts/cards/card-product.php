<?php
/* 
 * Component: Product Card
 * Context: Used inside the Loop
 */
global $product;
if ( ! $product ) return;
?>

<div class="prod-card">
    <div class="prod-image-wrap">
        <a href="<?php the_permalink(); ?>">
            <?php 
            if ( has_post_thumbnail() ) {
                echo woocommerce_get_product_thumbnail('woocommerce_thumbnail', array('class' => 'prod-img')); 
            } else {
                echo '<img src="https://placehold.co/600x800/1a1a1a/dedede?text=Product" class="prod-img" alt="' . get_the_title() . '">';
            }
            ?>
        </a>
    </div>
    <div class="prod-info">
        <span class="prod-name"><?php the_title(); ?></span>
        <span class="prod-price"><?php echo $product->get_price_html(); ?></span>
    </div>
</div>
