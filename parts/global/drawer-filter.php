<?php
/**
 * Component: Filter Drawer
 * Description: Slide-down or Slide-out panel for product filtering.
 */
?>
<div id="filter-drawer" class="fixed inset-0 z-[50] hidden pointer-events-none">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm opacity-0 transition-opacity duration-500" id="filter-backdrop"></div>

    <!-- Panel -->
    <div class="absolute top-0 right-0 h-full w-[400px] bg-surface border-l border-border transform translate-x-full transition-transform duration-500 ease-liquid pointer-events-auto p-8">
        <div class="flex justify-between items-center mb-8">
            <h3 class="font-heading text-3xl text-white">Filters</h3>
            <button id="close-filter" class="text-text-secondary hover:text-gold transition-colors">
                <i class="ph ph-x text-2xl"></i>
            </button>
        </div>
        
        <div class="filter-content font-tech text-sm text-text-secondary">
            <p>Filter options will go here.</p>
        </div>
    </div>
</div>
