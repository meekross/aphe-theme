<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package aphe
 */

?>

	<footer id="colophon" class="site-footer bg-bg-charcoal text-text-muted border-t border-border-light">
        <div class="max-w-[1400px] mx-auto px-6 md:px-12 py-32">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-16 lg:gap-32">
                
                <!-- Col 1: Brand -->
                <div class="flex flex-col gap-8">
                    <div class="logo font-display text-4xl text-white">APHÈ</div>
                    <p class="font-ui text-base leading-relaxed max-w-[280px]">
                        Minimal luxury lingerie built on the idea that true confidence begins from within.
                    </p>
                    <div class="socials flex gap-6 mt-auto">
                        <a href="#" class="hover:text-gold transition-colors text-sm">IG</a>
                        <a href="#" class="hover:text-gold transition-colors text-sm">TK</a>
                        <a href="#" class="hover:text-gold transition-colors text-sm">PN</a>
                    </div>
                </div>

                <!-- Col 2: Shop -->
                <div class="flex flex-col gap-6">
                    <h4 class="font-ui text-sm uppercase tracking-[0.2em] text-white mb-4">Shop</h4>
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer-shop',
                            'menu_class'     => 'flex flex-col gap-4 list-none p-0 m-0 footer-menu text-base',
                            'container'      => false,
                            'fallback_cb'    => false,
                        )
                    );
                    ?>
                </div>

                <!-- Col 3: Care -->
                <div class="flex flex-col gap-6">
                    <h4 class="font-ui text-sm uppercase tracking-[0.2em] text-white mb-4">Care</h4>
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer-care',
                            'menu_class'     => 'flex flex-col gap-4 list-none p-0 m-0 footer-menu text-base',
                            'container'      => false,
                            'fallback_cb'    => false,
                        )
                    );
                    ?>
                </div>

                <!-- Col 4: Newsletter -->
                <div class="flex flex-col gap-8">
                    <h4 class="font-ui text-sm uppercase tracking-[0.2em] text-white">Newsletter</h4>
                    <p class="font-ui text-base leading-relaxed">Subscribe to receive updates, access to exclusive deals, and more.</p>
                    <form class="flex border-b border-border-light pb-4">
                        <input type="email" placeholder="Your email" class="bg-transparent border-none text-white w-full focus:outline-none font-ui text-base placeholder:text-text-muted">
                        <button type="submit" class="text-gold uppercase text-xs tracking-widest hover:text-white transition-colors">Join</button>
                    </form>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="flex flex-col md:flex-row justify-between items-center mt-32 pt-8 border-t border-border-light text-sm font-ui uppercase tracking-wider opacity-80">
                <div class="copyright">&copy; <?php echo date('Y'); ?> Aphè. All rights reserved.</div>
                <div class="credits mt-4 md:mt-0">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer-legal',
                            'menu_class'     => 'flex gap-8 list-none p-0 m-0 footer-legal-menu',
                            'container'      => false,
                            'fallback_cb'    => false,
                        )
                    );
                    ?>
                </div>
            </div>
        </div>
	</footer><!-- #colophon -->
</div><!-- #content -->

<?php get_template_part('parts/global/drawer-filter'); ?>

<?php wp_footer(); ?>

</body>
</html>
