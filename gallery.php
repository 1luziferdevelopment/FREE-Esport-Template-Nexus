<?php 
require_once 'includes/header.php'; 
?>

<!-- Subpage Hero Sektion -->
<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center; position: relative;">
    <div class="container animate-on-scroll">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Galerie</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">
            Momente & Eindrücke unserer Events
        </p>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-section">
    <div class="container">
        
        <!-- Category Filters -->
        <div class="gallery-filters animate-on-scroll">
            <button class="gallery-filter-btn active" data-filter="all">Alle Bilder</button>
            <button class="gallery-filter-btn" data-filter="events">Events</button>
            <button class="gallery-filter-btn" data-filter="team">Team</button>
            <button class="gallery-filter-btn" data-filter="behind">Behind the Scenes</button>
        </div>
        
        <!-- Masonry Grid -->
        <div class="gallery-grid animate-on-scroll">
            
            <!-- Helper to generate clean SVG placeholder images inline -->
            <?php
            function get_gallery_placeholder($text, $color1 = '#0a0a0f', $color2 = '#00f0ff', $height = 300) {
                $svg = '<svg width="500" height="'.$height.'" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="g-'.$text.'" x1="0" y1="0" x2="1" y2="1">
                            <stop stop-color="'.$color1.'"/>
                            <stop offset="1" stop-color="'.$color2.'" stop-opacity="0.25"/>
                        </linearGradient>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#g-'.$text.')"/>
                    <rect x="10" y="10" width="480" height="'.($height - 20).'" fill="none" stroke="'.$color2.'" stroke-opacity="0.1" stroke-width="1"/>
                    <text x="50%" y="50%" fill="#ffffff" font-family="Orbitron" font-weight="900" font-size="18" text-anchor="middle" dominant-baseline="middle">'.$text.'</text>
                </svg>';
                return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
            }
            
            // Initial placeholder is a very small empty black rect so lazy load loads the real one
            $lazy_placeholder = 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><rect width="10" height="10" fill="#0d0d13"/></svg>');
            ?>

            <!-- Item 1: Events -->
            <div class="gallery-item" data-category="events">
                <div class="gallery-img-wrapper">
                    <img src="<?php echo $lazy_placeholder; ?>" 
                         data-src="<?php echo get_gallery_placeholder('VCT Champions Berlin', '#0a0a0f', '#00f0ff', 350); ?>" 
                         data-fullsrc="<?php echo get_gallery_placeholder('VCT Champions Berlin', '#0a0a0f', '#00f0ff', 600); ?>" 
                         alt="NEXUS auf der VCT Champions Bühne in Berlin" 
                         class="gallery-img lazy-load">
                    <div class="gallery-item-overlay">
                        <h3 class="gallery-item-title">VCT Champions Berlin</h3>
                        <span class="gallery-item-category">Events</span>
                    </div>
                </div>
            </div>

            <!-- Item 2: Team -->
            <div class="gallery-item" data-category="team">
                <div class="gallery-img-wrapper">
                    <img src="<?php echo $lazy_placeholder; ?>" 
                         data-src="<?php echo get_gallery_placeholder('Valorant Team Photo', '#0a0a0f', '#0080ff', 280); ?>" 
                         data-fullsrc="<?php echo get_gallery_placeholder('Valorant Team Photo', '#0a0a0f', '#0080ff', 500); ?>" 
                         alt="Offizielles Valorant Teamfoto 2026" 
                         class="gallery-img lazy-load">
                    <div class="gallery-item-overlay">
                        <h3 class="gallery-item-title">Valorant Team Roster</h3>
                        <span class="gallery-item-category">Team</span>
                    </div>
                </div>
            </div>

            <!-- Item 3: Behind the Scenes -->
            <div class="gallery-item" data-category="behind">
                <div class="gallery-img-wrapper">
                    <img src="<?php echo $lazy_placeholder; ?>" 
                         data-src="<?php echo get_gallery_placeholder('Headquarters Bootcamp', '#0a0a0f', '#ff3b5c', 400); ?>" 
                         data-fullsrc="<?php echo get_gallery_placeholder('Headquarters Bootcamp', '#0a0a0f', '#ff3b5c', 600); ?>" 
                         alt="Bootcamp im Berliner NEXUS Hauptquartier" 
                         class="gallery-img lazy-load">
                    <div class="gallery-item-overlay">
                        <h3 class="gallery-item-title">Bootcamp Berlin</h3>
                        <span class="gallery-item-category">Behind the Scenes</span>
                    </div>
                </div>
            </div>

            <!-- Item 4: Events -->
            <div class="gallery-item" data-category="events">
                <div class="gallery-img-wrapper">
                    <img src="<?php echo $lazy_placeholder; ?>" 
                         data-src="<?php echo get_gallery_placeholder('Trophy Lift', '#0a0a0f', '#00ff88', 260); ?>" 
                         data-fullsrc="<?php echo get_gallery_placeholder('Trophy Lift', '#0a0a0f', '#00ff88', 500); ?>" 
                         alt="Pokalübergabe ESL Meisterschaft" 
                         class="gallery-img lazy-load">
                    <div class="gallery-item-overlay">
                        <h3 class="gallery-item-title">ESL Trophy Lift</h3>
                        <span class="gallery-item-category">Events</span>
                    </div>
                </div>
            </div>

            <!-- Item 5: Behind the Scenes -->
            <div class="gallery-item" data-category="behind">
                <div class="gallery-img-wrapper">
                    <img src="<?php echo $lazy_placeholder; ?>" 
                         data-src="<?php echo get_gallery_placeholder('LoL Review Session', '#0a0a0f', '#00f0ff', 320); ?>" 
                         data-fullsrc="<?php echo get_gallery_placeholder('LoL Review Session', '#0a0a0f', '#00f0ff', 550); ?>" 
                         alt="Analyse-Session LoL-Team" 
                         class="gallery-img lazy-load">
                    <div class="gallery-item-overlay">
                        <h3 class="gallery-item-title">LoL Review Session</h3>
                        <span class="gallery-item-category">Behind the Scenes</span>
                    </div>
                </div>
            </div>

            <!-- Item 6: Team -->
            <div class="gallery-item" data-category="team">
                <div class="gallery-img-wrapper">
                    <img src="<?php echo $lazy_placeholder; ?>" 
                         data-src="<?php echo get_gallery_placeholder('LoL Team Roster', '#0a0a0f', '#0080ff', 330); ?>" 
                         data-fullsrc="<?php echo get_gallery_placeholder('LoL Team Roster', '#0a0a0f', '#0080ff', 550); ?>" 
                         alt="Offizielles League of Legends Teamfoto 2026" 
                         class="gallery-img lazy-load">
                    <div class="gallery-item-overlay">
                        <h3 class="gallery-item-title">LoL Team Roster</h3>
                        <span class="gallery-item-category">Team</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php 
require_once 'includes/footer.php'; 
?>
