<?php
/**
 * Component: Icon Button
 * Args: $icon (Phosphor Icon Class), $url (Optional), $label (Screen Reader)
 */
$icon  = $args['icon'] ?? 'ph-circle';
$url   = $args['url'] ?? '#';
$label = $args['label'] ?? 'Button';
?>

<a href="<?php echo esc_url($url); ?>" class="group inline-flex items-center justify-center w-10 h-10 rounded-full border border-transparent hover:border-gold transition-colors duration-300" aria-label="<?php echo esc_attr($label); ?>">
    <i class="ph <?php echo esc_attr($icon); ?> text-xl text-text-secondary group-hover:text-gold transition-colors"></i>
</a>
