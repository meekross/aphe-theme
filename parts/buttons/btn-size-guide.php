<?php
/**
 * Component: Size Guide Button & Modal (Tabbed Version)
 * 
 * Logic: Fetches ALL 'size_guide' posts and displays them as tabs in the modal.
 */

// Fetch all Size Guide posts
$guides = get_posts( array(
    'post_type'      => 'size_guide',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order title',
    'order'          => 'ASC',
) );

if ( empty( $guides ) ) return;
?>

<!-- Size Guide Trigger -->
<button id="trigger-size-guide" class="group flex items-center gap-2 text-xs uppercase tracking-widest text-text-secondary hover:text-gold transition-colors duration-300 mt-4 mb-6">
    <i class="ph ph-ruler text-lg"></i>
    <span class="border-b border-transparent group-hover:border-gold transition-all">Size Guide</span>
</button>

<!-- Size Guide Modal (Hidden by default) -->
<div id="modal-size-guide" class="fixed inset-0 z-[9999] hidden opacity-0 transition-opacity duration-500" aria-hidden="true">
    
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" id="close-size-guide-backdrop"></div>
    
    <!-- Content Panel -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[90vw] max-w-4xl bg-surface border border-border p-8 shadow-2xl transform scale-95 transition-transform duration-500 flex flex-col max-h-[80vh]" id="modal-panel">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-6 border-b border-border pb-4 shrink-0">
            <h3 class="font-heading text-2xl text-gold italic">Size Guide</h3>
            <button id="close-size-guide" class="text-text-secondary hover:text-white transition-colors">
                <i class="ph ph-x text-2xl"></i>
            </button>
        </div>

        <!-- Tabs Navigation -->
        <div class="flex border-b border-border mb-6 overflow-x-auto shrink-0">
            <?php foreach ( $guides as $index => $guide ) : ?>
                <button class="sg-tab-link px-6 py-3 text-xs font-tech uppercase tracking-[2px] text-text-secondary hover:text-gold transition-colors border-b-2 border-transparent <?php echo $index === 0 ? 'active border-gold text-white' : ''; ?>" 
                        data-target="sg-tab-<?php echo $guide->ID; ?>">
                    <?php echo esc_html( $guide->post_title ); ?>
                </button>
            <?php endforeach; ?>
        </div>
        
        <!-- Tabs Content -->
        <div class="flex-1 overflow-y-auto custom-scrollbar">
            <?php foreach ( $guides as $index => $guide ) : ?>
                <div id="sg-tab-<?php echo $guide->ID; ?>" class="sg-tab-content <?php echo $index === 0 ? '' : 'hidden'; ?>">
                    <div class="prose prose-invert prose-sm max-w-none font-tech text-text-primary">
                        <?php echo apply_filters( 'the_content', $guide->post_content ); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

