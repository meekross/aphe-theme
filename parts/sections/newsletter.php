<?php
/**
 * Newsletter Section
 * 
 * Split layout: Image left, Form right (or centered layout as per concept).
 * The concept showed a centered layout in the footer area, but let's make a dedicated section if needed.
 * Actually, the footer already has a newsletter column. 
 * But the concept might have a dedicated section before the footer.
 * Let's create a dedicated split section as per the plan "Split layout newsletter signup".
 */
?>

<section class="newsletter-section-split grid grid-cols-1 md:grid-cols-2 h-[600px]">
    
    <!-- Left: Image -->
    <div class="relative h-full overflow-hidden">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/newsletter-bg.jpg" alt="Newsletter" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/20"></div>
    </div>

    <!-- Right: Content -->
    <div class="bg-bg-charcoal flex flex-col justify-center items-center text-center p-12 md:p-24">
        <span class="font-ui text-xs uppercase tracking-widest text-gold mb-4">The Inner Circle</span>
        <h2 class="font-display text-4xl md:text-5xl text-white mb-6">Join the List</h2>
        <p class="font-ui text-sm text-text-muted max-w-md mb-12 leading-relaxed">
            Be the first to know about new collections, exclusive events, and private sales. 
            Plus, receive 10% off your first order.
        </p>

        <form class="w-full max-w-md flex flex-col gap-6">
            <div class="relative border-b border-border-light pb-2">
                <input type="email" placeholder="Your email address" class="w-full bg-transparent border-none text-white focus:outline-none font-ui text-sm placeholder:text-text-muted/50">
            </div>
            <button type="submit" class="btn btn-primary w-full justify-center">
                Subscribe
            </button>
        </form>
    </div>

</section>
