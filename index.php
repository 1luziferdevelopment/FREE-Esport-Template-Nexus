<?php 
require_once 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="hero-section">
    <!-- Particles Canvas -->
    <canvas id="particles-canvas" class="hero-canvas"></canvas>
    <div class="hero-grid-overlay"></div>
    <div class="hero-glow-sphere hero-glow-sphere-1"></div>
    <div class="hero-glow-sphere hero-glow-sphere-2"></div>
    
    <div class="hero-content fade-in-up">
        <span class="hero-badge">Official Esport Organization</span>
        <h1 class="hero-title glitch-text" data-text="<?php echo ORG_NAME; ?>">
            We Are <span>NEXUS</span>
        </h1>
        <p class="hero-tagline">
            <?php echo SITE_TAGLINE; ?>. Wir dominieren die Arena und definieren das Gaming von morgen neu.
        </p>
        <div class="hero-actions">
            <a href="team.php" class="btn btn-primary" id="hero-btn-team">Roster ansehen</a>
            <a href="matches.php" class="btn btn-outline" id="hero-btn-matches">Matches</a>
        </div>
    </div>
</section>

<!-- Next Match Countdown Sektion -->
<section class="py-section scanlines" style="background-color: var(--bg-secondary); border-top: 1px solid rgba(255, 255, 255, 0.05); border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
    <div class="container">
        <div class="animate-on-scroll">
            <div class="featured-match" style="margin-bottom: 0;">
                <div class="match-header">
                    <span class="match-league">VALORANT Champions Tour 2026</span>
                    <span class="match-time-tag">Live in Kürze</span>
                </div>
                
                <div class="match-versus-area">
                    <div class="match-team">
                        <!-- We use SVG inline logos to ensure they look beautiful and load instantly without asset files -->
                        <div class="match-team-logo nexus">
                            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2L2 22H7L12 12L17 22H22L12 2Z" fill="#00f0ff" filter="drop-shadow(0 0 8px #00f0ff)"/>
                            </svg>
                        </div>
                        <div class="match-team-name"><?php echo ORG_NAME; ?></div>
                    </div>
                    
                    <div class="match-vs-sign">VS</div>
                    
                    <div class="match-team">
                        <div class="match-team-logo">
                            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2L22 8L22 16L12 22L2 16L2 8L12 2Z" fill="#ff3b5c" filter="drop-shadow(0 0 8px #ff3b5c)"/>
                            </svg>
                        </div>
                        <div class="match-team-name">Apex Predators</div>
                    </div>
                </div>
                
                <div class="match-countdown-wrapper">
                    <div class="countdown-label">Match-Start Countdown</div>
                    <!-- Countdown target: 4 days in the future for simulation -->
                    <?php 
                        $target_time = date('Y-m-d H:i:s', strtotime('+4 days 14 hours 23 minutes'));
                    ?>
                    <div class="countdown-timer" id="match-countdown" data-datetime="<?php echo $target_time; ?>">
                        <div class="countdown-unit">
                            <div class="countdown-val" id="cd-days">00</div>
                            <div class="countdown-name">Tage</div>
                        </div>
                        <div class="countdown-unit">
                            <div class="countdown-val" id="cd-hours">00</div>
                            <div class="countdown-name">Std</div>
                        </div>
                        <div class="countdown-unit">
                            <div class="countdown-val" id="cd-mins">00</div>
                            <div class="countdown-name">Min</div>
                        </div>
                        <div class="countdown-unit">
                            <div class="countdown-val" id="cd-secs">00</div>
                            <div class="countdown-name">Sek</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Highlights / Feature Cards -->
<section class="py-section">
    <div class="container">
        <div class="text-center animate-on-scroll">
            <h2 class="section-title">Unsere Highlights</h2>
            <p style="max-width: 600px; margin: 0 auto 4rem;">Erfolge, die uns definieren. Entdecke, was NEXUS Esports antreibt.</p>
        </div>
        
        <div class="grid grid-3">
            <div class="card-glass animate-on-scroll animate-delay-100">
                <div class="stat-counter">
                    <div class="stat-number" data-target="92" data-suffix="%">0%</div>
                    <div class="stat-label">Win Rate 2025</div>
                </div>
                <p class="text-center" style="font-size: 0.95rem;">Unsere Teams haben im vergangenen Jahr die europäische Division dominiert und eine überragende Siegesserie erzielt.</p>
            </div>
            
            <div class="card-glass animate-on-scroll animate-delay-200">
                <div class="stat-counter">
                    <div class="stat-number" data-target="15" data-suffix="+">0</div>
                    <div class="stat-label">Meisterschaften</div>
                </div>
                <p class="text-center" style="font-size: 0.95rem;">Goldpokale in League of Legends, Valorant, CS2 und Rocket League auf internationaler Ebene.</p>
            </div>
            
            <div class="card-glass animate-on-scroll animate-delay-300">
                <div class="stat-counter">
                    <div class="stat-number" data-target="2.5" data-suffix="M">0</div>
                    <div class="stat-label">Aktive Fans</div>
                </div>
                <p class="text-center" style="font-size: 0.95rem;">Eine weltweite Community, die uns bei jedem Match über Twitch, YouTube und Discord unterstützt.</p>
            </div>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<section class="py-section" style="background-color: var(--bg-secondary); border-top: 1px solid rgba(255, 255, 255, 0.05); border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
    <div class="container">
        <div class="flex-between mb-8 animate-on-scroll" style="flex-wrap: wrap; gap: 15px;">
            <div>
                <h2 class="section-title" style="margin-bottom: 0;">Neueste News</h2>
            </div>
            <a href="news.php" class="btn btn-outline" style="padding: 0.5rem 1.5rem;" id="news-more-btn">Alle News lesen</a>
        </div>
        
        <div class="grid grid-3">
            <!-- News Card 1 -->
            <article class="news-card animate-on-scroll animate-delay-100">
                <div class="news-card-img-wrap">
                    <span class="news-card-category tag">Turniere</span>
                    <svg width="100%" height="200" style="background-color: #1a1a2e;" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="news-g1" x1="0" y1="0" x2="1" y2="1">
                                <stop stop-color="#0a0a0f"/>
                                <stop offset="1" stop-color="#00f0ff" stop-opacity="0.2"/>
                            </linearGradient>
                        </defs>
                        <rect width="100%" height="100%" fill="url(#news-g1)"/>
                        <text x="50%" y="50%" fill="#e8e8f0" font-family="Orbitron" font-size="16" text-anchor="middle" dominant-baseline="middle">VCT 2026 Finals</text>
                    </svg>
                </div>
                <div class="news-card-body">
                    <h3 class="news-card-title"><a href="news.php" id="news-link-1">NEXUS Valorant zieht ins große VCT Finale ein!</a></h3>
                    <p class="news-card-text">Nach einem packenden 3:1 Sieg im Halbfinale stehen unsere Jungs vor der größten Herausforderung der Saison.</p>
                    <div class="news-card-footer">
                        <span>27. Mai 2026</span>
                        <a href="news.php" class="read-more-link">Weiterlesen</a>
                    </div>
                </div>
            </article>

            <!-- News Card 2 -->
            <article class="news-card animate-on-scroll animate-delay-200">
                <div class="news-card-img-wrap">
                    <span class="news-card-category tag">Roster</span>
                    <svg width="100%" height="200" style="background-color: #1a1a2e;" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="news-g2" x1="0" y1="0" x2="1" y2="1">
                                <stop stop-color="#0a0a0f"/>
                                <stop offset="1" stop-color="#0080ff" stop-opacity="0.2"/>
                            </linearGradient>
                        </defs>
                        <rect width="100%" height="100%" fill="url(#news-g2)"/>
                        <text x="50%" y="50%" fill="#e8e8f0" font-family="Orbitron" font-size="16" text-anchor="middle" dominant-baseline="middle">CS2 Roster Update</text>
                    </svg>
                </div>
                <div class="news-card-body">
                    <h3 class="news-card-title"><a href="news.php" id="news-link-2">Willkommen im Team: "Viper" verstärkt CS2</a></h3>
                    <p class="news-card-text">Wir freuen uns, den Neuzugang unseres Counter-Strike 2 Rosters bekanntzugeben. Ein neuer Leader für die AWP.</p>
                    <div class="news-card-footer">
                        <span>24. Mai 2026</span>
                        <a href="news.php" class="read-more-link">Weiterlesen</a>
                    </div>
                </div>
            </article>

            <!-- News Card 3 -->
            <article class="news-card animate-on-scroll animate-delay-300">
                <div class="news-card-img-wrap">
                    <span class="news-card-category tag">Ankündigungen</span>
                    <svg width="100%" height="200" style="background-color: #1a1a2e;" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="news-g3" x1="0" y1="0" x2="1" y2="1">
                                <stop stop-color="#0a0a0f"/>
                                <stop offset="1" stop-color="#ff3b5c" stop-opacity="0.15"/>
                            </linearGradient>
                        </defs>
                        <rect width="100%" height="100%" fill="url(#news-g3)"/>
                        <text x="50%" y="50%" fill="#e8e8f0" font-family="Orbitron" font-size="16" text-anchor="middle" dominant-baseline="middle">Merch Drop</text>
                    </svg>
                </div>
                <div class="news-card-body">
                    <h3 class="news-card-title"><a href="news.php" id="news-link-3">Der limitierte Neon Drop 2026 ist jetzt live</a></h3>
                    <p class="news-card-text">Unsere brandneue Bekleidungskollektion im futuristischen Cyber-Look. Nur solange der Vorrat reicht im Merch-Shop.</p>
                    <div class="news-card-footer">
                        <span>20. Mai 2026</span>
                        <a href="news.php" class="read-more-link">Weiterlesen</a>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- Partner scrolling marquee -->
<section class="py-section" style="overflow: hidden; background-color: var(--bg-primary);">
    <div class="container">
        <div class="text-center animate-on-scroll">
            <h3 style="font-family: var(--font-heading); font-size: 1rem; color: var(--text-secondary); letter-spacing: 3px; text-transform: uppercase; margin-bottom: 3rem;">
                Unterstützt von unseren Partnern
            </h3>
        </div>
        
        <!-- Marquee Slider Container -->
        <div style="width: 100%; overflow: hidden; position: relative;" class="animate-on-scroll">
            <style>
                @keyframes marquee {
                    0% { transform: translateX(0); }
                    100% { transform: translateX(-50%); }
                }
                .marquee-track {
                    display: flex;
                    width: max-content;
                    animation: marquee 25s linear infinite;
                    gap: 60px;
                }
                .marquee-track:hover {
                    animation-play-state: paused;
                }
                .partner-logo-item {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    opacity: 0.4;
                    transition: opacity var(--transition-fast), filter var(--transition-fast);
                    filter: grayscale(1);
                }
                .partner-logo-item:hover {
                    opacity: 1;
                    filter: grayscale(0) drop-shadow(0 0 8px rgba(0, 240, 255, 0.3));
                }
            </style>
            
            <div class="marquee-track">
                <!-- 1st set -->
                <div class="partner-logo-item">
                    <svg width="150" height="50" viewBox="0 0 150 50" xmlns="http://www.w3.org/2000/svg">
                        <text x="50%" y="60%" fill="#ffffff" font-family="Orbitron" font-weight="900" font-size="20" text-anchor="middle">INTEL</text>
                    </svg>
                </div>
                <div class="partner-logo-item">
                    <svg width="150" height="50" viewBox="0 0 150 50" xmlns="http://www.w3.org/2000/svg">
                        <text x="50%" y="60%" fill="#00ff88" font-family="Orbitron" font-weight="900" font-size="20" text-anchor="middle">RAZER</text>
                    </svg>
                </div>
                <div class="partner-logo-item">
                    <svg width="150" height="50" viewBox="0 0 150 50" xmlns="http://www.w3.org/2000/svg">
                        <text x="50%" y="60%" fill="#00f0ff" font-family="Orbitron" font-weight="900" font-size="20" text-anchor="middle">CORSAIR</text>
                    </svg>
                </div>
                <div class="partner-logo-item">
                    <svg width="150" height="50" viewBox="0 0 150 50" xmlns="http://www.w3.org/2000/svg">
                        <text x="50%" y="60%" fill="#ffffff" font-family="Orbitron" font-weight="900" font-size="20" text-anchor="middle">NVIDIA</text>
                    </svg>
                </div>
                <div class="partner-logo-item">
                    <svg width="150" height="50" viewBox="0 0 150 50" xmlns="http://www.w3.org/2000/svg">
                        <text x="50%" y="60%" fill="#ff3b5c" font-family="Orbitron" font-weight="900" font-size="20" text-anchor="middle">MSI</text>
                    </svg>
                </div>
                
                <!-- Duplicate for seamless looping -->
                <div class="partner-logo-item">
                    <svg width="150" height="50" viewBox="0 0 150 50" xmlns="http://www.w3.org/2000/svg">
                        <text x="50%" y="60%" fill="#ffffff" font-family="Orbitron" font-weight="900" font-size="20" text-anchor="middle">INTEL</text>
                    </svg>
                </div>
                <div class="partner-logo-item">
                    <svg width="150" height="50" viewBox="0 0 150 50" xmlns="http://www.w3.org/2000/svg">
                        <text x="50%" y="60%" fill="#00ff88" font-family="Orbitron" font-weight="900" font-size="20" text-anchor="middle">RAZER</text>
                    </svg>
                </div>
                <div class="partner-logo-item">
                    <svg width="150" height="50" viewBox="0 0 150 50" xmlns="http://www.w3.org/2000/svg">
                        <text x="50%" y="60%" fill="#00f0ff" font-family="Orbitron" font-weight="900" font-size="20" text-anchor="middle">CORSAIR</text>
                    </svg>
                </div>
                <div class="partner-logo-item">
                    <svg width="150" height="50" viewBox="0 0 150 50" xmlns="http://www.w3.org/2000/svg">
                        <text x="50%" y="60%" fill="#ffffff" font-family="Orbitron" font-weight="900" font-size="20" text-anchor="middle">NVIDIA</text>
                    </svg>
                </div>
                <div class="partner-logo-item">
                    <svg width="150" height="50" viewBox="0 0 150 50" xmlns="http://www.w3.org/2000/svg">
                        <text x="50%" y="60%" fill="#ff3b5c" font-family="Orbitron" font-weight="900" font-size="20" text-anchor="middle">MSI</text>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
require_once 'includes/footer.php'; 
?>
