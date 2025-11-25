<?php
/* 
 * Component: Liquid Button
 * Args: $text (Button Label), $type (submit/button), $class (Extra classes)
 */
$text = $args['text'] ?? 'Submit';
$type = $args['type'] ?? 'button';
$class = $args['class'] ?? '';
?>

<button type="<?php echo esc_attr($type); ?>" class="group relative overflow-hidden border border-border px-8 py-3 text-text-primary <?php echo esc_attr($class); ?>">
    <!-- The Burgundy Liquid Layer -->
    <span class="absolute inset-0 w-full h-full bg-burgundy transform -translate-x-[101%] group-hover:translate-x-0 transition-transform duration-500 ease-liquid"></span>
    
    <!-- The Text (Layers on top) -->
    <span class="relative z-10 font-tech text-xs uppercase tracking-widest group-hover:text-white transition-colors duration-300">
        <?php echo esc_html($text); ?>
    </span>
</button>
