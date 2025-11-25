<?php
/**
 * Feature Card Component (Split Layout)
 * 
 * Reusable card for "New Arrivals" or "Seasonal" highlights.
 * Matches the "Dark Luxe" concept: Split layout with Image and Text.
 * 
 * Expects $args array with: title, subtitle, image, link, label, inverted (bool)
 */

$title = $args['title'] ?? 'Collection';
$subtitle = $args['subtitle'] ?? 'New Season';
$image = $args['image'] ?? get_template_directory_uri() . '/assets/images/placeholder-feature.jpg';
$link = $args['link'] ?? '#';
$label = $args['label'] ?? 'Shop Now';
$inverted = $args['inverted'] ?? false; // If true, Image on Right, Text on Left
?>

<div class="feature-card grid grid-cols-1 md:grid-cols-2 min-h-[80vh] border-y border-border-light bg-bg-charcoal overflow-hidden group">
    
    <!-- Image Column -->
    <div class="col-img relative h-[50vh] md:h-auto overflow-hidden <?php echo $inverted ? 'md:order-2' : ''; ?>">
        <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?>" class="parallax-img absolute w-full h-[120%] object-cover top-[-10%] opacity-80 transition-transform duration-700 ease-out group-hover:scale-105">
        
        <!-- Badge Logo -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 font-display italic text-3xl text-gold mix-blend-difference">
            Aphè
        </div>
    </div>

    <!-- Text Column -->
    <div class="col-text flex flex-col justify-center items-center text-center p-12 md:p-24 <?php echo $inverted ? 'md:order-1' : ''; ?>">
        <span class="font-ui text-xs uppercase tracking-[0.25em] text-gold mb-6 opacity-90">
            <?php echo esc_html($subtitle); ?>
        </span>
        
        <h2 class="font-display text-5xl md:text-6xl lg:text-7xl font-light italic text-white mb-8 leading-[1.1]">
            <?php echo esc_html($title); ?>
        </h2>
        
        <div class="max-w-md mx-auto mb-12">
            <p class="font-display text-lg text-text-muted leading-relaxed font-light">
                Experience the epitome of luxury with our latest collection. 
                Designed to empower and inspire.
            </p>
        </div>

        <a href="<?php echo esc_url($link); ?>" class="btn btn-outline group-hover:bg-gold/10 group-hover:border-gold group-hover:text-white transition-all">
            <?php echo esc_html($label); ?>
        </a>
    </div>

</div>
