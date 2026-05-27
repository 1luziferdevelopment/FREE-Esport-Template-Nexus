<?php 
require_once 'includes/header.php'; 
?>

<!-- Subpage Hero Sektion -->
<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center; position: relative;">
    <div class="container animate-on-scroll">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Unser Roster</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">
            Professionelle Athleten im Einsatz
        </p>
    </div>
</section>

<!-- Team Section -->
<section class="py-section">
    <div class="container">
        <!-- Division Filters -->
        <div class="team-filters animate-on-scroll" id="team-filter-container">
            <button class="filter-btn active" data-filter="all">Alle Teams</button>
            <button class="filter-btn" data-filter="valorant">Valorant</button>
            <button class="filter-btn" data-filter="lol">League of Legends</button>
            <button class="filter-btn" data-filter="cs2">Counter-Strike 2</button>
        </div>
        
        <!-- Team Grid -->
        <div class="team-grid animate-on-scroll">
            
            <!-- VALORANT TEAM -->
            <!-- Player 1 -->
            <div class="team-card-wrap" data-team="valorant">
                <a href="player-detail.php?player=apex" class="team-card" style="text-decoration: none; display: block;">
                    <div class="team-image-container">
                        <svg width="100%" height="100%" viewBox="0 0 100 120" style="background-color: #0b0b10;" xmlns="http://www.w3.org/2000/svg">
                            <rect width="100%" height="100%" fill="#0a0a0f"/>
                            <circle cx="50" cy="45" r="22" fill="#12121a" stroke="var(--accent-primary)" stroke-width="0.5"/>
                            <path d="M20 100 C 20 80, 80 80, 80 100" fill="#12121a" stroke="var(--accent-primary)" stroke-width="0.5"/>
                            <text x="50" y="112" fill="var(--text-secondary)" font-family="Orbitron" font-size="6" text-anchor="middle">VALORANT</text>
                        </svg>
                    </div>
                    <div class="team-overlay">
                        <div class="player-ign">Apex <span>[C]</span></div>
                        <div class="player-role">IGL / Duelist</div>
                        <div class="player-stats">
                            <div class="stat-item">
                                <div class="stat-val">295</div>
                                <div class="stat-name">ACS</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-val">1.42</div>
                                <div class="stat-name">K/D</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-val">74%</div>
                                <div class="stat-name">KAST</div>
                            </div>
                        </div>
                        <div class="team-socials">
                            <span style="color: var(--accent-primary); font-family: var(--font-heading); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; display: inline-flex; align-items: center; gap: 5px;">Profil Ansehen &rarr;</span>
                        </div>
                    </div>
                </a>
            </div>
            
            <!-- Player 2 -->
            <div class="team-card-wrap" data-team="valorant">
                <a href="player-detail.php?player=chronos" class="team-card" style="text-decoration: none; display: block;">
                    <div class="team-image-container">
                        <svg width="100%" height="100%" viewBox="0 0 100 120" style="background-color: #0b0b10;" xmlns="http://www.w3.org/2000/svg">
                            <rect width="100%" height="100%" fill="#0a0a0f"/>
                            <circle cx="50" cy="45" r="22" fill="#12121a" stroke="var(--accent-primary)" stroke-width="0.5"/>
                            <path d="M20 100 C 20 80, 80 80, 80 100" fill="#12121a" stroke="var(--accent-primary)" stroke-width="0.5"/>
                            <text x="50" y="112" fill="var(--text-secondary)" font-family="Orbitron" font-size="6" text-anchor="middle">VALORANT</text>
                        </svg>
                    </div>
                    <div class="team-overlay">
                        <div class="player-ign">Chronos</div>
                        <div class="player-role">Initiator</div>
                        <div class="player-stats">
                            <div class="stat-item">
                                <div class="stat-val">220</div>
                                <div class="stat-name">ACS</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-val">1.21</div>
                                <div class="stat-name">K/D</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-val">82%</div>
                                <div class="stat-name">KAST</div>
                            </div>
                        </div>
                        <div class="team-socials">
                            <span style="color: var(--accent-primary); font-family: var(--font-heading); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; display: inline-flex; align-items: center; gap: 5px;">Profil Ansehen &rarr;</span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- LEAGUE OF LEGENDS TEAM -->
            <!-- Player 3 -->
            <div class="team-card-wrap" data-team="lol">
                <a href="player-detail.php?player=zenith" class="team-card" style="text-decoration: none; display: block;">
                    <div class="team-image-container">
                        <svg width="100%" height="100%" viewBox="0 0 100 120" style="background-color: #0b0b10;" xmlns="http://www.w3.org/2000/svg">
                            <rect width="100%" height="100%" fill="#0a0a0f"/>
                            <circle cx="50" cy="45" r="22" fill="#12121a" stroke="var(--accent-secondary)" stroke-width="0.5"/>
                            <path d="M20 100 C 20 80, 80 80, 80 100" fill="#12121a" stroke="var(--accent-secondary)" stroke-width="0.5"/>
                            <text x="50" y="112" fill="var(--text-secondary)" font-family="Orbitron" font-size="6" text-anchor="middle">LEAGUE OF LEGENDS</text>
                        </svg>
                    </div>
                    <div class="team-overlay">
                        <div class="player-ign">Zenith</div>
                        <div class="player-role">Midlaner</div>
                        <div class="player-stats">
                            <div class="stat-item">
                                <div class="stat-val">5.8</div>
                                <div class="stat-name">KDA</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-val">8.9</div>
                                <div class="stat-name">CS/Min</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-val">68%</div>
                                <div class="stat-name">KP%</div>
                            </div>
                        </div>
                        <div class="team-socials">
                            <span style="color: var(--accent-secondary); font-family: var(--font-heading); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; display: inline-flex; align-items: center; gap: 5px;">Profil Ansehen &rarr;</span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Player 4 -->
            <div class="team-card-wrap" data-team="lol">
                <a href="player-detail.php?player=kaiser" class="team-card" style="text-decoration: none; display: block;">
                    <div class="team-image-container">
                        <svg width="100%" height="100%" viewBox="0 0 100 120" style="background-color: #0b0b10;" xmlns="http://www.w3.org/2000/svg">
                            <rect width="100%" height="100%" fill="#0a0a0f"/>
                            <circle cx="50" cy="45" r="22" fill="#12121a" stroke="var(--accent-secondary)" stroke-width="0.5"/>
                            <path d="M20 100 C 20 80, 80 80, 80 100" fill="#12121a" stroke="var(--accent-secondary)" stroke-width="0.5"/>
                            <text x="50" y="112" fill="var(--text-secondary)" font-family="Orbitron" font-size="6" text-anchor="middle">LEAGUE OF LEGENDS</text>
                        </svg>
                    </div>
                    <div class="team-overlay">
                        <div class="player-ign">Kaiser</div>
                        <div class="player-role">Jungler</div>
                        <div class="player-stats">
                            <div class="stat-item">
                                <div class="stat-val">4.2</div>
                                <div class="stat-name">KDA</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-val">72%</div>
                                <div class="stat-name">Obj%</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-val">65%</div>
                                <div class="stat-name">KP%</div>
                            </div>
                        </div>
                        <div class="team-socials">
                            <span style="color: var(--accent-secondary); font-family: var(--font-heading); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; display: inline-flex; align-items: center; gap: 5px;">Profil Ansehen &rarr;</span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- COUNTER-STRIKE 2 TEAM -->
            <!-- Player 5 -->
            <div class="team-card-wrap" data-team="cs2">
                <a href="player-detail.php?player=viper" class="team-card" style="text-decoration: none; display: block;">
                    <div class="team-image-container">
                        <svg width="100%" height="100%" viewBox="0 0 100 120" style="background-color: #0b0b10;" xmlns="http://www.w3.org/2000/svg">
                            <rect width="100%" height="100%" fill="#0a0a0f"/>
                            <circle cx="50" cy="45" r="22" fill="#12121a" stroke="var(--danger)" stroke-width="0.5"/>
                            <path d="M20 100 C 20 80, 80 80, 80 100" fill="#12121a" stroke="var(--danger)" stroke-width="0.5"/>
                            <text x="50" y="112" fill="var(--text-secondary)" font-family="Orbitron" font-size="6" text-anchor="middle">CS2</text>
                        </svg>
                    </div>
                    <div class="team-overlay">
                        <div class="player-ign">Viper</div>
                        <div class="player-role">AWP / Entry</div>
                        <div class="player-stats">
                            <div class="stat-item">
                                <div class="stat-val">1.35</div>
                                <div class="stat-name">Rating 2.0</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-val">87.5</div>
                                <div class="stat-name">ADR</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-val">52%</div>
                                <div class="stat-name">HS%</div>
                            </div>
                        </div>
                        <div class="team-socials">
                            <span style="color: var(--danger); font-family: var(--font-heading); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; display: inline-flex; align-items: center; gap: 5px;">Profil Ansehen &rarr;</span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Player 6 -->
            <div class="team-card-wrap" data-team="cs2">
                <a href="player-detail.php?player=specter" class="team-card" style="text-decoration: none; display: block;">
                    <div class="team-image-container">
                        <svg width="100%" height="100%" viewBox="0 0 100 120" style="background-color: #0b0b10;" xmlns="http://www.w3.org/2000/svg">
                            <rect width="100%" height="100%" fill="#0a0a0f"/>
                            <circle cx="50" cy="45" r="22" fill="#12121a" stroke="var(--danger)" stroke-width="0.5"/>
                            <path d="M20 100 C 20 80, 80 80, 80 100" fill="#12121a" stroke="var(--danger)" stroke-width="0.5"/>
                            <text x="50" y="112" fill="var(--text-secondary)" font-family="Orbitron" font-size="6" text-anchor="middle">CS2</text>
                        </svg>
                    </div>
                    <div class="team-overlay">
                        <div class="player-ign">Specter</div>
                        <div class="player-role">Rifler / Lurker</div>
                        <div class="player-stats">
                            <div class="stat-item">
                                <div class="stat-val">1.18</div>
                                <div class="stat-name">Rating 2.0</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-val">82.1</div>
                                <div class="stat-name">ADR</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-val">58%</div>
                                <div class="stat-name">HS%</div>
                            </div>
                        </div>
                        <div class="team-socials">
                            <span style="color: var(--danger); font-family: var(--font-heading); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; display: inline-flex; align-items: center; gap: 5px;">Profil Ansehen &rarr;</span>
                        </div>
                    </div>
                </a>
            </div>
            
        </div>

        <!-- Staff Section -->
        <div class="staff-section animate-on-scroll">
            <div class="text-center mb-8">
                <h2 class="section-title">Coaches & Management</h2>
            </div>
            
            <div class="staff-grid">
                <!-- Staff 1 -->
                <div class="staff-card">
                    <svg width="60" height="60" viewBox="0 0 24 24" fill="none" class="staff-photo" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="12" fill="var(--bg-tertiary)"/>
                        <circle cx="12" cy="9" r="4" fill="var(--accent-secondary)"/>
                        <path d="M6 18 C 6 15, 18 15, 18 18" fill="none" stroke="var(--accent-secondary)" stroke-width="2"/>
                    </svg>
                    <div class="staff-name">Sarah 'Nova' Vance</div>
                    <div class="staff-title">General Manager</div>
                </div>
                
                <!-- Staff 2 -->
                <div class="staff-card">
                    <svg width="60" height="60" viewBox="0 0 24 24" fill="none" class="staff-photo" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="12" fill="var(--bg-tertiary)"/>
                        <circle cx="12" cy="9" r="4" fill="var(--accent-secondary)"/>
                        <path d="M6 18 C 6 15, 18 15, 18 18" fill="none" stroke="var(--accent-secondary)" stroke-width="2"/>
                    </svg>
                    <div class="staff-name">Markus 'CoachM' Becker</div>
                    <div class="staff-title">Head Coach (LoL)</div>
                </div>

                <!-- Staff 3 -->
                <div class="staff-card">
                    <svg width="60" height="60" viewBox="0 0 24 24" fill="none" class="staff-photo" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="12" fill="var(--bg-tertiary)"/>
                        <circle cx="12" cy="9" r="4" fill="var(--accent-secondary)"/>
                        <path d="M6 18 C 6 15, 18 15, 18 18" fill="none" stroke="var(--accent-secondary)" stroke-width="2"/>
                    </svg>
                    <div class="staff-name">Viktor 'Zeus' Romanov</div>
                    <div class="staff-title">Tactical Coach (Valorant)</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Client side Team filter logic -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('#team-filter-container .filter-btn');
    const teamCards = document.querySelectorAll('.team-grid .team-card-wrap');

    if (filterButtons.length > 0 && teamCards.length > 0) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                // Toggle active filter button style
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');

                teamCards.forEach(card => {
                    const cardTeam = card.getAttribute('data-team');

                    if (filter === 'all' || cardTeam === filter) {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'scale(1)';
                        }, 50);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.9)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 250);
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
