<?php
/**
 * Component: Category Card (Editorial)
 * Args: $title, $image_url, $link, $number
 */
$title = $args['title'] ?? 'Category';
$image = $args['image_url'] ?? '';
$link  = $args['link'] ?? '#';
$num   = $args['number'] ?? '01';
?>
<div class="ed-img-item h-[60vh] lg:h-screen w-full relative overflow-hidden border-b border-border group">
    <img src="<?php echo esc_url($image); ?>"
        class="ed-img w-full h-full object-cover filter brightness-60 grayscale-[30%] group-hover:brightness-90 group-hover:grayscale-0 transition-all duration-700 ease-liquid transform group-hover:scale-105" 
        alt="<?php echo esc_attr($title); ?>">
    
    <div class="ed-overlay absolute bottom-12 left-12 z-[2]">
        <a href="<?php echo esc_url($link); ?>" class="ed-btn font-tech text-[11px] text-white uppercase tracking-[2px] border-b border-gold pb-1 hover:text-gold transition-colors">
            Shop <?php echo esc_html($title); ?>
        </a>
    </div>
</div>
