<?php
/**
 * Hero Section (New Design)
 * 
 * Parallax image background with centered typography.
 */
?>

<section class="hero-section relative h-screen w-full overflow-hidden flex items-center justify-center bg-bg-charcoal text-white">
    
    <!-- Parallax Background -->
    <div class="parallax-container absolute inset-0 z-0">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-bg.jpg" alt="Goddess Energy" class="parallax-img opacity-60">
        <div class="absolute inset-0 bg-gradient-to-b from-bg-body/30 via-transparent to-bg-body"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 text-center mix-blend-difference">
        <h1 class="font-display text-display leading-[0.85] tracking-tighter reveal-text">
            <span>GODDESS</span>
            <span class="italic text-gold ml-12">Energy</span>
        </h1>
        
        <div class="mt-8 reveal-text delay-300">
            <span class="font-ui text-sm uppercase tracking-[0.2em] opacity-80">
                Luxury Lingerie for the Modern Muse
            </span>
        </div>

        <div class="mt-12 reveal-text delay-500">
            <span>
                <a href="#" class="btn btn-primary">
                    Shop Collection
                </a>
            </span>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-12 left-1/2 -translate-x-1/2 animate-bounce opacity-50">
        <span class="font-ui text-[10px] uppercase tracking-widest">Scroll</span>
    </div>
</section>
