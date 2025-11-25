<?php
/**
 * Component: Editorial Layout (Sticky Categories)
 */
?>
<section class="editorial-layout flex flex-col lg:flex-row border-b border-border relative">
    <!-- Left: Sticky Navigation -->
    <div class="ed-sticky w-full lg:w-[35%] h-auto lg:h-screen sticky top-0 flex flex-col justify-center p-12 border-r border-border bg-bg z-[5]">
        <div class="cat-list flex flex-col gap-4">
            <div class="cat-link font-heading text-5xl text-[#444] hover:text-white hover:italic hover:translate-x-5 transition-all duration-300 cursor-pointer active leading-none group" data-target="ed-img-1">
                Bodysuits <span class="text-sm text-gold align-super ml-1 font-tech opacity-0 group-hover:opacity-100 transition-opacity">01</span>
            </div>
            <div class="cat-link font-heading text-5xl text-[#444] hover:text-white hover:italic hover:translate-x-5 transition-all duration-300 cursor-pointer leading-none group" data-target="ed-img-2">
                Lingerie Sets <span class="text-sm text-gold align-super ml-1 font-tech opacity-0 group-hover:opacity-100 transition-opacity">02</span>
            </div>
            <div class="cat-link font-heading text-5xl text-[#444] hover:text-white hover:italic hover:translate-x-5 transition-all duration-300 cursor-pointer leading-none group" data-target="ed-img-3">
                Silk Robes <span class="text-sm text-gold align-super ml-1 font-tech opacity-0 group-hover:opacity-100 transition-opacity">03</span>
            </div>
            <div class="cat-link font-heading text-5xl text-[#444] hover:text-white hover:italic hover:translate-x-5 transition-all duration-300 cursor-pointer leading-none group" data-target="ed-img-4">
                Accessories <span class="text-sm text-gold align-super ml-1 font-tech opacity-0 group-hover:opacity-100 transition-opacity">04</span>
            </div>
        </div>
    </div>

    <!-- Right: Scrolling Images -->
    <div class="ed-scroll w-full lg:w-[65%]">
        <!-- Image 01 -->
        <div id="ed-img-1" class="ed-img-item h-[60vh] lg:h-screen w-full relative overflow-hidden border-b border-border group">
            <img src="https://images.unsplash.com/photo-1620799140408-ed5341cd2431?q=80&w=1200&auto=format&fit=crop"
                class="ed-img w-full h-full object-cover filter brightness-60 grayscale-[30%] group-hover:brightness-90 group-hover:grayscale-0 transition-all duration-700 ease-liquid transform group-hover:scale-105" alt="Bodysuit">
            <div class="ed-overlay absolute bottom-12 left-12 z-[2]">
                <a href="#" class="ed-btn font-tech text-[11px] text-white uppercase tracking-[2px] border-b border-gold pb-1 hover:text-gold transition-colors">Shop Bodysuits</a>
            </div>
        </div>
        <!-- Image 02 -->
        <div id="ed-img-2" class="ed-img-item h-[60vh] lg:h-screen w-full relative overflow-hidden border-b border-border group">
            <img src="https://images.unsplash.com/photo-1576183910317-b25921f7cf55?q=80&w=1200&auto=format&fit=crop"
                class="ed-img w-full h-full object-cover filter brightness-60 grayscale-[30%] group-hover:brightness-90 group-hover:grayscale-0 transition-all duration-700 ease-liquid transform group-hover:scale-105" alt="Sets">
            <div class="ed-overlay absolute bottom-12 left-12 z-[2]">
                <a href="#" class="ed-btn font-tech text-[11px] text-white uppercase tracking-[2px] border-b border-gold pb-1 hover:text-gold transition-colors">Shop Sets</a>
            </div>
        </div>
        <!-- Image 03 -->
        <div id="ed-img-3" class="ed-img-item h-[60vh] lg:h-screen w-full relative overflow-hidden border-b border-border group">
            <img src="https://images.unsplash.com/photo-1596120449174-0e10d3d5508e?q=80&w=1200&auto=format&fit=crop"
                class="ed-img w-full h-full object-cover filter brightness-60 grayscale-[30%] group-hover:brightness-90 group-hover:grayscale-0 transition-all duration-700 ease-liquid transform group-hover:scale-105" alt="Silk">
            <div class="ed-overlay absolute bottom-12 left-12 z-[2]">
                <a href="#" class="ed-btn font-tech text-[11px] text-white uppercase tracking-[2px] border-b border-gold pb-1 hover:text-gold transition-colors">Shop Silk</a>
            </div>
        </div>
        <!-- Image 04 (Placeholder for Accessories) -->
        <div id="ed-img-4" class="ed-img-item h-[60vh] lg:h-screen w-full relative overflow-hidden border-b border-border group">
            <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4f9d?q=80&w=1200&auto=format&fit=crop"
                class="ed-img w-full h-full object-cover filter brightness-60 grayscale-[30%] group-hover:brightness-90 group-hover:grayscale-0 transition-all duration-700 ease-liquid transform group-hover:scale-105" alt="Accessories">
            <div class="ed-overlay absolute bottom-12 left-12 z-[2]">
                <a href="#" class="ed-btn font-tech text-[11px] text-white uppercase tracking-[2px] border-b border-gold pb-1 hover:text-gold transition-colors">Shop Accessories</a>
            </div>
        </div>
    </div>
</section>
