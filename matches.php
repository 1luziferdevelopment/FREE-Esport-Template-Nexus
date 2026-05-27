<?php 
require_once 'includes/header.php'; 
?>

<!-- Subpage Hero Sektion -->
<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center; position: relative;">
    <div class="container animate-on-scroll">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Matches & Ergebnisse</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">
            Unsere Spielzeiten & Match-Statistiken
        </p>
    </div>
</section>

<!-- Upcoming Matches Section -->
<section class="py-section matches-section">
    <div class="container">
        <div class="text-center animate-on-scroll">
            <h2 class="section-title">Nächstes Highlight Match</h2>
        </div>
        
        <div class="animate-on-scroll">
            <div class="featured-match">
                <div class="match-header">
                    <span class="match-league">VALORANT Champions Tour 2026</span>
                    <span class="match-time-tag">31. Mai 2026 - 19:00 CEST</span>
                </div>
                
                <div class="match-versus-area">
                    <div class="match-team">
                        <div class="match-team-logo nexus">
                            <svg width="100" height="100" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2L2 22H7L12 12L17 22H22L12 2Z" fill="#00f0ff" filter="drop-shadow(0 0 10px #00f0ff)"/>
                            </svg>
                        </div>
                        <div class="match-team-name"><?php echo ORG_NAME; ?></div>
                    </div>
                    
                    <div class="match-vs-sign">VS</div>
                    
                    <div class="match-team">
                        <div class="match-team-logo">
                            <svg width="100" height="100" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2L22 8L22 16L12 22L2 16L2 8L12 2Z" fill="#ff3b5c" filter="drop-shadow(0 0 10px #ff3b5c)"/>
                            </svg>
                        </div>
                        <div class="match-team-name">Apex Predators</div>
                    </div>
                </div>
                
                <div class="match-countdown-wrapper">
                    <div class="countdown-label">Match beginnt in</div>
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

<!-- Past Matches Section -->
<section class="py-section" style="background-color: var(--bg-secondary); border-top: 1px solid rgba(255, 255, 255, 0.05);">
    <div class="container">
        <div class="flex-between mb-8 animate-on-scroll" style="flex-wrap: wrap; gap: 15px;">
            <div>
                <h2 class="section-title" style="margin-bottom: 0;">Letzte Ergebnisse</h2>
            </div>
            <!-- Game filters for matches -->
            <div class="team-filters" id="match-filter-container" style="margin-bottom: 0;">
                <button class="filter-btn active" data-filter="all">Alle</button>
                <button class="filter-btn" data-filter="valorant">Valorant</button>
                <button class="filter-btn" data-filter="lol">LoL</button>
                <button class="filter-btn" data-filter="cs2">CS2</button>
            </div>
        </div>
        
        <div class="matches-grid animate-on-scroll">
            
            <!-- Match 1 (Win) -->
            <a href="match-detail.php?match=1" class="match-card win-card" data-game="valorant" style="text-decoration: none; display: flex; flex-direction: column;">
                <div class="match-card-header">
                    <span>VALORANT Champions Tour</span>
                    <span>25. Mai 2026</span>
                </div>
                <div class="match-card-versus">
                    <div class="match-card-team">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 22H7L12 12L17 22H22L12 2Z" fill="#00f0ff"/></svg>
                        <span>NEXUS</span>
                    </div>
                    <div class="match-card-score win">3</div>
                </div>
                <div class="match-card-versus">
                    <div class="match-card-team">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#a0a0b0"/></svg>
                        <span>Fenix Gaming</span>
                    </div>
                    <div class="match-card-score loss">1</div>
                </div>
                <div class="match-card-footer">
                    <span>Upper Bracket Semis</span>
                    <span class="badge badge-win">WIN</span>
                </div>
            </a>

            <!-- Match 2 (Win) -->
            <a href="match-detail.php?match=2" class="match-card win-card" data-game="lol" style="text-decoration: none; display: flex; flex-direction: column;">
                <div class="match-card-header">
                    <span>Prime League Division 1</span>
                    <span>22. Mai 2026</span>
                </div>
                <div class="match-card-versus">
                    <div class="match-card-team">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 22H7L12 12L17 22H22L12 2Z" fill="#00f0ff"/></svg>
                        <span>NEXUS</span>
                    </div>
                    <div class="match-card-score win">2</div>
                </div>
                <div class="match-card-versus">
                    <div class="match-card-team">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#a0a0b0"/></svg>
                        <span>Unicorns of esports</span>
                    </div>
                    <div class="match-card-score loss">0</div>
                </div>
                <div class="match-card-footer">
                    <span>Regular Season - W12</span>
                    <span class="badge badge-win">WIN</span>
                </div>
            </a>

            <!-- Match 3 (Loss) -->
            <a href="match-detail.php?match=3" class="match-card loss-card" data-game="cs2" style="text-decoration: none; display: flex; flex-direction: column;">
                <div class="match-card-header">
                    <span>ESL Meisterschaft</span>
                    <span>18. Mai 2026</span>
                </div>
                <div class="match-card-versus">
                    <div class="match-card-team">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 22H7L12 12L17 22H22L12 2Z" fill="#00f0ff"/></svg>
                        <span>NEXUS</span>
                    </div>
                    <div class="match-card-score loss">1</div>
                </div>
                <div class="match-card-versus">
                    <div class="match-card-team">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#ff3b5c"/></svg>
                        <span>BIG Clan</span>
                    </div>
                    <div class="match-card-score win">2</div>
                </div>
                <div class="match-card-footer">
                    <span>Group Stage Match 4</span>
                    <span class="badge badge-loss">LOSS</span>
                </div>
            </a>

            <!-- Match 4 (Win) -->
            <a href="match-detail.php?match=4" class="match-card win-card" data-game="lol" style="text-decoration: none; display: flex; flex-direction: column;">
                <div class="match-card-header">
                    <span>Prime League Division 1</span>
                    <span>15. Mai 2026</span>
                </div>
                <div class="match-card-versus">
                    <div class="match-card-team">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 22H7L12 12L17 22H22L12 2Z" fill="#00f0ff"/></svg>
                        <span>NEXUS</span>
                    </div>
                    <div class="match-card-score win">2</div>
                </div>
                <div class="match-card-versus">
                    <div class="match-card-team">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#a0a0b0"/></svg>
                        <span>SK Gaming Prime</span>
                    </div>
                    <div class="match-card-score loss">1</div>
                </div>
                <div class="match-card-footer">
                    <span>Regular Season - W11</span>
                    <span class="badge badge-win">WIN</span>
                </div>
            </a>

            <!-- Match 5 (Win) -->
            <a href="match-detail.php?match=5" class="match-card win-card" data-game="cs2" style="text-decoration: none; display: flex; flex-direction: column;">
                <div class="match-card-header">
                    <span>ESL Meisterschaft</span>
                    <span>12. Mai 2026</span>
                </div>
                <div class="match-card-versus">
                    <div class="match-card-team">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 22H7L12 12L17 22H22L12 2Z" fill="#00f0ff"/></svg>
                        <span>NEXUS</span>
                    </div>
                    <div class="match-card-score win">2</div>
                </div>
                <div class="match-card-versus">
                    <div class="match-card-team">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#a0a0b0"/></svg>
                        <span>ALTERNATE aTTaX</span>
                    </div>
                    <div class="match-card-score loss">0</div>
                </div>
                <div class="match-card-footer">
                    <span>Group Stage Match 3</span>
                    <span class="badge badge-win">WIN</span>
                </div>
            </a>

            <!-- Match 6 (Loss) -->
            <a href="match-detail.php?match=6" class="match-card loss-card" data-game="valorant" style="text-decoration: none; display: flex; flex-direction: column;">
                <div class="match-card-header">
                    <span>VALORANT Champions Tour</span>
                    <span>09. Mai 2026</span>
                </div>
                <div class="match-card-versus">
                    <div class="match-card-team">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 22H7L12 12L17 22H22L12 2Z" fill="#00f0ff"/></svg>
                        <span>NEXUS</span>
                    </div>
                    <div class="match-card-score loss">0</div>
                </div>
                <div class="match-card-versus">
                    <div class="match-card-team">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#ff3b5c"/></svg>
                        <span>Fnatic</span>
                    </div>
                    <div class="match-card-score win">3</div>
                </div>
                <div class="match-card-footer">
                    <span>Challengers Group stage</span>
                    <span class="badge badge-loss">LOSS</span>
                </div>
            </a>

        </div>
    </div>
</section>

<!-- Matches Filtering Client Script -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('#match-filter-container .filter-btn');
    const matchCards = document.querySelectorAll('.matches-grid .match-card');

    if (filterButtons.length > 0 && matchCards.length > 0) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');

                matchCards.forEach(card => {
                    const cardGame = card.getAttribute('data-game');

                    if (filter === 'all' || cardGame === filter) {
                        card.style.display = 'flex';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'scale(1)';
                        }, 50);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.9)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 200);
                    }
                });
            });
        });
    }
});
</script>

<?php 
require_once 'includes/footer.php'; 
?>
