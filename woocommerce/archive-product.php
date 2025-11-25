<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * @package aphe
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="main-content" style="padding-top: 180px; min-height: 80vh;">
    
    <!-- Archive Header -->
    <div class="bs-header">
        <h1 class="bs-main"><?php woocommerce_page_title(); ?></h1>
        <?php if ( is_product_category() ) : ?>
            <div class="body-copy" style="margin: 20px auto 0; max-width: 600px; text-align: center; font-size: 1rem;">
                <?php do_action( 'woocommerce_archive_description' ); ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Product Grid -->
    <div class="product-grid" style="padding: 0 5vw 150px 5vw;">
        <?php
        if ( have_posts() ) {
            while ( have_posts() ) {
                the_post();
                get_template_part( 'parts/cards/card-product' );
            }
        } else {
            ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 100px 0;">
                <p class="body-copy">No products found.</p>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn" style="margin-top: 20px; display: inline-block;">Return Home</a>
            </div>
            <?php
        }
        ?>
    </div>
</div>

<?php
get_footer();
