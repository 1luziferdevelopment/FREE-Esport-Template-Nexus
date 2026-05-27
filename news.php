<?php 
require_once 'includes/header.php'; 
?>

<!-- Subpage Hero Sektion -->
<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center; position: relative;">
    <div class="container animate-on-scroll">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">News & Updates</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">
            Neuigkeiten aus dem NEXUS-Universum
        </p>
    </div>
</section>

<!-- News Feed Section -->
<section class="py-section">
    <div class="container">
        
        <!-- Featured News Card at the Top -->
        <div class="animate-on-scroll">
            <article class="featured-news">
                <a href="news-article.php?slug=nexus-vct-finale-2026" class="featured-news-img-link">
                    <svg width="100%" height="100%" style="min-height: 350px; background-color: #1a1a2e;" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="feat-g" x1="0" y1="0" x2="1" y2="1">
                                <stop stop-color="#0a0a0f"/>
                                <stop offset="0.5" stop-color="#12121a"/>
                                <stop offset="1" stop-color="#00f0ff" stop-opacity="0.3"/>
                            </linearGradient>
                        </defs>
                        <rect width="100%" height="100%" fill="url(#feat-g)"/>
                        <text x="50%" y="50%" fill="#ffffff" font-family="Orbitron" font-weight="900" font-size="28" text-anchor="middle" dominant-baseline="middle">VALORANT ROAD TO CHAMPIONS</text>
                    </svg>
                </a>
                <div class="featured-news-content">
                    <div class="news-meta">
                        <span class="tag">Turniere</span>
                        <span>27. Mai 2026</span>
                    </div>
                    <h2 class="featured-news-title">
                        <a href="news-article.php?slug=nexus-vct-finale-2026" style="color: #ffffff; transition: color var(--transition-fast);" onmouseover="this.style.color='var(--accent-primary)'" onmouseout="this.style.color='#ffffff'">
                            NEXUS Valorant zieht ins große VCT Finale ein!
                        </a>
                    </h2>
                    <p class="featured-news-text">
                        Nach einem packenden 3:1 Sieg im Halbfinale gegen die favorisierten Giants Esports stehen unsere Jungs vor der größten Herausforderung der Vereinsgeschichte. Erfahre hier alles zu den Match-Highlights und den Stimmen der Spieler.
                    </p>
                    <div>
                        <a href="news-article.php?slug=nexus-vct-finale-2026" class="btn btn-primary" style="padding: 0.6rem 1.5rem;">Ganzen Artikel lesen</a>
                    </div>
                </div>
            </article>
        </div>

        <!-- News Grid -->
        <div class="news-grid">
            
            <!-- Article 1 -->
            <article class="news-card animate-on-scroll animate-delay-100">
                <div class="news-card-img-wrap">
                    <span class="news-card-category tag">Roster</span>
                    <svg width="100%" height="200" style="background-color: #1a1a2e;" xmlns="http://www.w3.org/2000/svg">
                        <rect width="100%" height="100%" fill="#12121a"/>
                        <text x="50%" y="50%" fill="#e8e8f0" font-family="Orbitron" font-size="16" text-anchor="middle" dominant-baseline="middle">CS2 Viper Join</text>
                    </svg>
                </div>
                <div class="news-card-body">
                    <h3 class="news-card-title"><a href="news-article.php?slug=bootcamp-berlin-2026">Willkommen im Team: "Viper" verstärkt CS2</a></h3>
                    <p class="news-card-text">Wir freuen uns, den Neuzugang unseres Counter-Strike 2 Rosters bekanntzugeben. Ein neuer Leader für die AWP.</p>
                    <div class="news-card-footer">
                        <span>24. Mai 2026</span>
                        <a href="news-article.php?slug=bootcamp-berlin-2026" class="read-more-link">Weiterlesen</a>
                    </div>
                </div>
            </article>

            <!-- Article 2 -->
            <article class="news-card animate-on-scroll animate-delay-200">
                <div class="news-card-img-wrap">
                    <span class="news-card-category tag">Ankündigungen</span>
                    <svg width="100%" height="200" style="background-color: #1a1a2e;" xmlns="http://www.w3.org/2000/svg">
                        <rect width="100%" height="100%" fill="#12121a"/>
                        <text x="50%" y="50%" fill="#e8e8f0" font-family="Orbitron" font-size="16" text-anchor="middle" dominant-baseline="middle">Merch Neon Drop</text>
                    </svg>
                </div>
                <div class="news-card-body">
                    <h3 class="news-card-title"><a href="news-article.php?slug=bootcamp-berlin-2026">Der limitierte Neon Drop 2026 ist jetzt live</a></h3>
                    <p class="news-card-text">Unsere brandneue Bekleidungskollektion im futuristischen Cyber-Look. Nur solange der Vorrat reicht im Merch-Shop.</p>
                    <div class="news-card-footer">
                        <span>20. Mai 2026</span>
                        <a href="news-article.php?slug=bootcamp-berlin-2026" class="read-more-link">Weiterlesen</a>
                    </div>
                </div>
            </article>

            <!-- Article 3 -->
            <article class="news-card animate-on-scroll animate-delay-300">
                <div class="news-card-img-wrap">
                    <span class="news-card-category tag">Turniere</span>
                    <svg width="100%" height="200" style="background-color: #1a1a2e;" xmlns="http://www.w3.org/2000/svg">
                        <rect width="100%" height="100%" fill="#12121a"/>
                        <text x="50%" y="50%" fill="#e8e8f0" font-family="Orbitron" font-size="16" text-anchor="middle" dominant-baseline="middle">LoL Semis Review</text>
                    </svg>
                </div>
                <div class="news-card-body">
                    <h3 class="news-card-title"><a href="#">Prime League Playoffs: Review gegen SK Prime</a></h3>
                    <p class="news-card-text">Unser LoL-Kader holt einen wichtigen 2:1 Sieg. Wir analysieren die Draft-Entscheidungen und Schlüsselszenen im Baron-Pit.</p>
                    <div class="news-card-footer">
                        <span>16. Mai 2026</span>
                        <a href="#" class="read-more-link">Weiterlesen</a>
                    </div>
                </div>
            </article>

            <!-- Article 4 -->
            <article class="news-card animate-on-scroll animate-delay-100">
                <div class="news-card-img-wrap">
                    <span class="news-card-category tag">Ankündigungen</span>
                    <svg width="100%" height="200" style="background-color: #1a1a2e;" xmlns="http://www.w3.org/2000/svg">
                        <rect width="100%" height="100%" fill="#12121a"/>
                        <text x="50%" y="50%" fill="#e8e8f0" font-family="Orbitron" font-size="16" text-anchor="middle" dominant-baseline="middle">NEXUS Boot-Camp</text>
                    </svg>
                </div>
                <div class="news-card-body">
                    <h3 class="news-card-title"><a href="#">Bootcamp-Tagebücher: Road to Berlin</a></h3>
                    <p class="news-card-text">Exklusive Einblicke hinter die Kulissen unseres intensiven zehntägigen Bootcamps. So bereiten sich die Spieler vor.</p>
                    <div class="news-card-footer">
                        <span>10. Mai 2026</span>
                        <a href="#" class="read-more-link">Weiterlesen</a>
                    </div>
                </div>
            </article>

            <!-- Article 5 -->
            <article class="news-card animate-on-scroll animate-delay-200">
                <div class="news-card-img-wrap">
                    <span class="news-card-category tag">Partners</span>
                    <svg width="100%" height="200" style="background-color: #1a1a2e;" xmlns="http://www.w3.org/2000/svg">
                        <rect width="100%" height="100%" fill="#12121a"/>
                        <text x="50%" y="50%" fill="#e8e8f0" font-family="Orbitron" font-size="16" text-anchor="middle" dominant-baseline="middle">Razer Partnership</text>
                    </svg>
                </div>
                <div class="news-card-body">
                    <h3 class="news-card-title"><a href="#">Razer verlängert Partnerschaft bis 2028</a></h3>
                    <p class="news-card-text">Drei weitere Jahre High-End Gaming-Peripherie für all unsere Roster. Wir feiern die Verlängerung mit einem Community-Gewinnspiel.</p>
                    <div class="news-card-footer">
                        <span>05. Mai 2026</span>
                        <a href="#" class="read-more-link">Weiterlesen</a>
                    </div>
                </div>
            </article>

        </div>
    </div>
</section>

<?php 
require_once 'includes/footer.php'; 
?>
