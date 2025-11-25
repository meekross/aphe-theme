<?php
/**
 * Component: Hero Spotlight
 */
?>
<header class="hero relative h-screen flex items-center justify-center overflow-hidden bg-black border-b border-border" id="hero">
    <!-- Video Background -->
    <video class="hero-video absolute inset-0 w-full h-full object-cover opacity-50 filter brightness-75" autoplay loop muted playsinline poster="https://images.unsplash.com/photo-1507679799987-c73779587ccf?q=80&w=2000&auto=format&fit=crop">
        <!-- Smooth Black Silk / Abstract Dark Fluid -->
        <source src="https://videos.pexels.com/video-files/3752524/3752524-uhd_2560_1440_25fps.mp4" type="video/mp4">
    </video>
    
    <!-- Spotlight Layer (Handled by JS) -->
    <div class="spotlight-layer absolute inset-0 pointer-events-none z-[2] mix-blend-overlay" style="background: radial-gradient(circle 300px at var(--x, 50%) var(--y, 50%), rgba(255, 255, 255, 0.15), transparent 100%);"></div>

    <!-- Content -->
    <div class="hero-content relative z-10 text-center mix-blend-difference">
        <span class="hero-pre block font-tech text-[11px] tracking-[4px] text-gold mb-6">COLLECTION NOIR 2025</span>
        <h1 class="hero-title text-[7vw] leading-[0.9] text-white font-light italic animate-breathe">
            Intimacy<br>is a Ritual
        </h1>
    </div>
</header>

<style>
@keyframes breathe {
    0%, 100% { opacity: 0.9; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.02); }
}
.animate-breathe {
    animation: breathe 6s ease-in-out infinite;
}
</style>
