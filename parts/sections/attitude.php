<?php
/**
 * Attitude Section
 * 
 * Full-width parallax image with overlay text.
 */
?>

<section class="attitude-section relative h-[80vh] w-full overflow-hidden flex items-center justify-center bg-bg-charcoal text-white">
    
    <!-- Parallax Background -->
    <div class="parallax-container absolute inset-0 z-0">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/attitude-bg.jpg" alt="Attitude" class="parallax-img opacity-70">
        <div class="absolute inset-0 bg-black/30"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 text-center max-w-4xl px-6">
        <h2 class="font-display text-display leading-none reveal-text">
            <span>Unapologetically</span>
            <br>
            <span class="italic text-gold">You</span>
        </h2>
        
        <div class="mt-8 reveal-text delay-300">
            <p class="font-ui text-base md:text-lg leading-relaxed opacity-90 max-w-2xl mx-auto">
                We design for the woman who knows her worth. Who dresses for herself, first and foremost. 
                Our pieces are a celebration of your strength, your softness, and everything in between.
            </p>
        </div>

        <div class="mt-12 reveal-text delay-500">
            <a href="#" class="btn btn-primary">
                Explore the Campaign
            </a>
        </div>
    </div>
</section>
