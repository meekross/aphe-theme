<?php
/**
 * The front page template file
 *
 * @package aphe
 */

get_header();
?>

<div class="main-content">

    <!-- HERO -->
    <?php
    $hero_heading = get_post_meta(get_the_ID(), '_aphe_hero_heading', true);
    $hero_img     = get_post_meta(get_the_ID(), '_aphe_hero_image', true);
    $hero_cta     = get_post_meta(get_the_ID(), '_aphe_hero_cta_text', true);
    $hero_link    = get_post_meta(get_the_ID(), '_aphe_hero_cta_link', true);

    $hero_heading = !empty($hero_heading) ? $hero_heading : 'Goddess <span style="font-style:italic; color:var(--gold-main);">Energy</span>';
    $hero_img     = !empty($hero_img) ? $hero_img : 'https://placehold.co/1920x1080/1a1a1a/dedede?text=Aphe+Hero';
    $hero_cta     = !empty($hero_cta) ? $hero_cta : 'Explore Collection';
    $hero_link    = !empty($hero_link) ? $hero_link : wc_get_page_permalink( 'shop' );
    ?>
    <section class="hero reveal-container">
        <img src="<?php echo esc_url($hero_img); ?>" alt="Hero" class="hero-bg parallax-img">
        <div style="z-index: 2;">
            <h1><?php echo wp_kses_post($hero_heading); ?></h1>
            <a href="<?php echo esc_url($hero_link); ?>" class="btn"><?php echo esc_html($hero_cta); ?></a>
        </div>
    </section>

    <!-- MARQUEE -->
    <?php
    $marquee_1 = get_post_meta(get_the_ID(), '_aphe_marquee_1', true);
    $marquee_2 = get_post_meta(get_the_ID(), '_aphe_marquee_2', true);
    $marquee_3 = get_post_meta(get_the_ID(), '_aphe_marquee_3', true);
    $marquee_4 = get_post_meta(get_the_ID(), '_aphe_marquee_4', true);

    $marquee_1 = !empty($marquee_1) ? $marquee_1 : 'Goddess Energy &mdash; Every Day';
    $marquee_2 = !empty($marquee_2) ? $marquee_2 : 'Confidence Begins Within';
    $marquee_3 = !empty($marquee_3) ? $marquee_3 : 'Exclusively Curated';
    $marquee_4 = !empty($marquee_4) ? $marquee_4 : 'Dark Luxe Aesthetic';
    ?>
    <div class="marquee-strip">
        <div class="marquee-content">
            <span><?php echo esc_html($marquee_1); ?></span>
            <span><?php echo esc_html($marquee_2); ?></span>
            <span><?php echo esc_html($marquee_3); ?></span>
            <span><?php echo esc_html($marquee_4); ?></span>
            <span><?php echo esc_html($marquee_1); ?></span>
            <span><?php echo esc_html($marquee_2); ?></span>
        </div>
    </div>

    <!-- PHILOSOPHY -->
    <?php
    $phil_heading = get_post_meta(get_the_ID(), '_aphe_phil_heading', true);
    $phil_p1      = get_post_meta(get_the_ID(), '_aphe_phil_p1', true);
    $phil_p2      = get_post_meta(get_the_ID(), '_aphe_phil_p2', true);

    $phil_heading = !empty($phil_heading) ? $phil_heading : 'Confidence begins from within.<br>Starting with what <span style="font-style:italic; color:var(--gold-main);">touches your skin.</span>';
    $phil_p1      = !empty($phil_p1) ? $phil_p1 : '<strong>APHÈ</strong> was born from a simple yet profound idea. The name derives from the Greek word "Afi" (Touch), yet it also serves as a diminutive of <strong>Aphrodite</strong>. A name that embodies the magic, the sweetness, and the aura of the modern woman.';
    $phil_p2      = !empty($phil_p2) ? $phil_p2 : 'We curate each piece not simply to be worn, but to make every woman feel like a goddess in her everyday life. Lingerie that embraces the body with lace details, satin textures, embroidery, and silhouettes that accentuate femininity without excess.';
    ?>
    <section class="philosophy reveal-container">
        <h2 class="phil-heading"><?php echo wp_kses_post($phil_heading); ?></h2>
        <div class="phil-grid">
            <p><?php echo wp_kses_post($phil_p1); ?></p>
            <p><?php echo wp_kses_post($phil_p2); ?></p>
        </div>
    </section>

    <!-- CARD 1: NEW ARRIVALS -->
    <?php
    // Retrieve Custom Fields
    $new_heading = get_post_meta(get_the_ID(), '_aphe_new_heading', true);
    $new_body    = get_post_meta(get_the_ID(), '_aphe_new_body', true);
    $new_img     = get_post_meta(get_the_ID(), '_aphe_new_image', true);
    $new_cta     = get_post_meta(get_the_ID(), '_aphe_new_cta_text', true);
    $new_link    = get_post_meta(get_the_ID(), '_aphe_new_cta_link', true);

    // Defaults
    $new_heading = !empty($new_heading) ? $new_heading : 'Mystery &<br>Elegance';
    $new_body    = !empty($new_body) ? $new_body : 'Our aesthetic is grounded in dark luxe tones—black, gold, deep burgundy—and sophisticated cuts that exude mystery.';
    $new_img     = !empty($new_img) ? $new_img : 'https://placehold.co/800x1000/1a1a1a/dedede?text=New+Arrivals';
    $new_cta     = !empty($new_cta) ? $new_cta : 'Shop Sets';
    $new_link    = !empty($new_link) ? $new_link : wc_get_page_permalink( 'shop' );
    ?>
    <section class="feature-section reveal-container">
        <div class="card">
            <div class="col-img">
                <img src="<?php echo esc_url($new_img); ?>" alt="Sets" class="parallax-img">
                <div class="badge-logo">APHÈ</div>
            </div>
            <div class="col-text">
                <!-- Meta label size increased -->
                <span class="meta-label">New Arrivals</span>

                <!-- Romantic Font, No text shadow -->
                <h3 class="h-feature"><?php echo wp_kses_post($new_heading); ?></h3>

                <p class="body-copy"><?php echo esc_html($new_body); ?></p>

                <!-- Thin, subtle line -->
                <div class="cta-arrow"><a href="<?php echo esc_url($new_link); ?>"><?php echo esc_html($new_cta); ?></a></div>
            </div>
        </div>
    </section>

    <!-- CARD 2: SEASONAL -->
    <?php
    // Retrieve Custom Fields
    $seas_heading = get_post_meta(get_the_ID(), '_aphe_seasonal_heading', true);
    $seas_body    = get_post_meta(get_the_ID(), '_aphe_seasonal_body', true);
    $seas_img     = get_post_meta(get_the_ID(), '_aphe_seasonal_image', true);
    $seas_cta     = get_post_meta(get_the_ID(), '_aphe_seasonal_cta_text', true);
    $seas_link    = get_post_meta(get_the_ID(), '_aphe_seasonal_cta_link', true);

    // Defaults
    $seas_heading = !empty($seas_heading) ? $seas_heading : 'Softness &<br>Strength';
    $seas_body    = !empty($seas_body) ? $seas_body : 'We believe that what you wear closest to your skin shapes how you move through the world.';
    $seas_img     = !empty($seas_img) ? $seas_img : 'https://placehold.co/800x1000/1a1a1a/dedede?text=Seasonal';
    $seas_cta     = !empty($seas_cta) ? $seas_cta : 'View Collection';
    $seas_link    = !empty($seas_link) ? $seas_link : wc_get_page_permalink( 'shop' );
    ?>
    <section class="feature-section reveal-container">
        <div class="card inverted">
            <div class="col-img">
                <img src="<?php echo esc_url($seas_img); ?>" alt="Seasonal" class="parallax-img">
                <div class="badge-logo">APHÈ</div>
            </div>
            <div class="col-text">
                <span class="meta-label">Seasonal</span>
                <h3 class="h-feature"><?php echo wp_kses_post($seas_heading); ?></h3>
                <p class="body-copy"><?php echo esc_html($seas_body); ?></p>
                <div class="cta-arrow"><a href="<?php echo esc_url($seas_link); ?>"><?php echo esc_html($seas_cta); ?></a></div>
            </div>
        </div>
    </section>

    <!-- BESTSELLERS -->
    <section class="best-sellers reveal-container">
        <div class="bs-header">
            <h2 class="bs-main">Curated Favorites</h2>
        </div>

        <div class="product-grid">
            <?php
            $args = array(
                'post_type' => 'product',
                'posts_per_page' => 4,
                'meta_key' => 'total_sales',
                'orderby' => 'meta_value_num',
            );
            $loop = new WP_Query( $args );
            if ( $loop->have_posts() ) {
                while ( $loop->have_posts() ) : $loop->the_post();
                    global $product;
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
                    <?php
                endwhile;
            } else {
                echo __( 'No products found' );
            }
            wp_reset_postdata();
            ?>
        </div>
    </section>

    <!-- ATTITUDE BANNER -->
    <?php
    $att_img     = get_post_meta(get_the_ID(), '_aphe_att_image', true);
    $att_title_1 = get_post_meta(get_the_ID(), '_aphe_att_title_1', true);
    $att_title_2 = get_post_meta(get_the_ID(), '_aphe_att_title_2', true);
    $att_foot_1  = get_post_meta(get_the_ID(), '_aphe_att_foot_1', true);
    $att_foot_2  = get_post_meta(get_the_ID(), '_aphe_att_foot_2', true);

    $att_img     = !empty($att_img) ? $att_img : 'https://placehold.co/1920x1080/1a1a1a/dedede?text=Attitude';
    $att_title_1 = !empty($att_title_1) ? $att_title_1 : 'Unapologetically';
    $att_title_2 = !empty($att_title_2) ? $att_title_2 : 'You';
    $att_foot_1  = !empty($att_foot_1) ? $att_foot_1 : 'Aphè Collection 2025';
    $att_foot_2  = !empty($att_foot_2) ? $att_foot_2 : 'Scroll to Explore';
    ?>
    <section class="attitude-section reveal-container">
        <div class="attitude-card">
            <img src="<?php echo esc_url($att_img); ?>" alt="Attitude" class="parallax-img">
            <div class="attitude-title">
                <span><?php echo esc_html($att_title_1); ?></span>
                <span><?php echo esc_html($att_title_2); ?></span>
            </div>
            <div class="attitude-footer">
                <span><?php echo esc_html($att_foot_1); ?></span>
                <span><?php echo esc_html($att_foot_2); ?></span>
            </div>
        </div>
    </section>

    <!-- NEWSLETTER -->
    <section class="newsletter-section reveal-container">
        <div class="nl-visual">
            <img src="https://placehold.co/600x800/1a1a1a/dedede?text=Newsletter" alt="Newsletter" class="nl-img">
        </div>
        <div class="nl-content">
            <h2 class="nl-headline">Join the<br>Inner Circle</h2>
            <form class="newsletter-form">
                <input type="email" placeholder="Your Email" class="nl-input">
                <button type="submit" class="nl-submit">Subscribe</button>
            </form>
        </div>
    </section>

</div>

<?php
get_footer();
