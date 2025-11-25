<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package aphe
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Global Atmosphere -->
<?php // get_template_part('parts/global/cursor-dot'); ?>

<header class="fixed top-0 w-full px-8 md:px-12 h-24 flex justify-between items-center z-[100] transition-all duration-500 mix-blend-difference text-white">
    
    <!-- Left Nav -->
    <nav class="hidden lg:flex gap-8">
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'menu-left',
                'menu_id'        => 'menu-left',
                'container'      => false,
                'menu_class'     => 'nav-menu flex gap-8 font-ui text-xs uppercase tracking-[0.15em]',
                'fallback_cb'    => false,
            )
        );
        ?>
    </nav>

    <!-- Logo -->
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="font-display text-4xl md:text-5xl tracking-tight hover:opacity-80 transition-opacity">
            APHÈ
        </a>
    </div>

    <!-- Right Nav & Actions -->
    <div class="flex items-center gap-8">
        <nav class="hidden lg:flex gap-8">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'menu-right',
                    'menu_id'        => 'menu-right',
                    'container'      => false,
                    'menu_class'     => 'nav-menu flex gap-8 font-ui text-xs uppercase tracking-[0.15em]',
                    'fallback_cb'    => false,
                )
            );
            ?>
        </nav>

        <div class="flex gap-6 font-ui text-xs uppercase tracking-[0.15em]">
            <a href="#" class="hover:text-gold transition-colors">Search</a>
            <a href="<?php echo function_exists('wc_get_cart_url') ? esc_url(wc_get_cart_url()) : '#'; ?>" class="hover:text-gold transition-colors">
                Bag (<?php echo function_exists('WC') ? WC()->cart->get_cart_contents_count() : '0'; ?>)
            </a>
        </div>
    </div>
</header>

<div id="content" class="site-content">
