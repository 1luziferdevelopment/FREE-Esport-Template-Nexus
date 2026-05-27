<?php 
require_once 'includes/header.php'; 
?>

<!-- Subpage Hero Sektion -->
<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center; position: relative;">
    <div class="container animate-on-scroll">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Über uns</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">
            Wer wir sind & was uns antreibt
        </p>
    </div>
</section>

<!-- Mission & Vision Section -->
<section class="py-section">
    <div class="container">
        <div class="grid grid-2" style="align-items: center;">
            <div class="animate-on-scroll">
                <h2 class="section-title">Unsere Mission</h2>
                <p style="font-size: 1.15rem; margin-bottom: 1.5rem; line-height: 1.8;">
                    Bei <strong><?php echo ORG_NAME; ?></strong> glauben wir an das unbegrenzte Potenzial von Talent, Leidenschaft und Technologie. Unsere Mission ist es, die besten Esport-Athleten der Welt zu vereinen, zu fördern und eine globale Gemeinschaft zu schaffen, die durch die Liebe zum wettbewerbsorientierten Gaming verbunden ist.
                </p>
                <p style="font-size: 1.1rem; color: var(--text-secondary); line-height: 1.7;">
                    Wir setzen neue Maßstäbe in der Professionalität des Esports – durch erstklassiges Coaching, modernste Gaming-Häuser und eine Kultur des gegenseitigen Respekts und Teamgeists.
                </p>
            </div>
            
            <div class="animate-on-scroll" style="position: relative; width: 100%; height: 350px; background-color: var(--bg-secondary); border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); overflow: hidden; display: flex; align-items: center; justify-content: center;">
                <svg width="200" height="200" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="10" stroke="url(#about-g1)" stroke-width="1.5" stroke-dasharray="5 5"/>
                    <path d="M12 2L2 22H7L12 12L17 22H22L12 2Z" fill="url(#about-g2)" filter="drop-shadow(0 0 15px rgba(0, 240, 255, 0.4))"/>
                    <defs>
                        <linearGradient id="about-g1" x1="2" y1="12" x2="22" y2="12" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#00f0ff" />
                            <stop offset="1" stop-color="#0080ff" />
                        </linearGradient>
                        <linearGradient id="about-g2" x1="2" y1="12" x2="22" y2="12" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#00f0ff" />
                            <stop offset="1" stop-color="#0080ff" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>
        </div>
    </div>
</section>

<!-- Timeline (Geschichte) Sektion -->
<section class="py-section" style="background-color: var(--bg-secondary); border-top: 1px solid rgba(255, 255, 255, 0.05); border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
    <div class="container">
        <div class="text-center animate-on-scroll">
            <h2 class="section-title">Unsere Geschichte</h2>
            <p style="max-width: 600px; margin: 0 auto 4rem;">Der Weg von einem kleinen Gaming-Clan zu einer der einflussreichsten Organisationen in Europa.</p>
        </div>
        
        <!-- Timeline Component -->
        <div style="position: relative; max-width: 800px; margin: 0 auto; padding: 20px 0;">
            <!-- Center Line -->
            <div style="position: absolute; width: 2px; height: 100%; top: 0; left: 50%; transform: translateX(-50%); background: linear-gradient(180deg, var(--accent-primary) 0%, var(--accent-secondary) 100%); opacity: 0.2;"></div>
            
            <style>
                .timeline-item {
                    position: relative;
                    margin-bottom: 50px;
                }
                .timeline-item::after {
                    content: '';
                    display: table;
                    clear: both;
                }
                .timeline-badge {
                    position: absolute;
                    width: 20px;
                    height: 20px;
                    background-color: var(--bg-primary);
                    border: 3px solid var(--accent-primary);
                    border-radius: 50%;
                    left: 50%;
                    top: 25px;
                    transform: translateX(-50%);
                    z-index: 5;
                    box-shadow: 0 0 10px var(--accent-primary);
                }
                .timeline-content {
                    width: 45%;
                    padding: 20px;
                    background-color: var(--bg-primary);
                    border: 1px solid rgba(255,255,255,0.05);
                    border-radius: 8px;
                    position: relative;
                }
                .timeline-item.left .timeline-content {
                    float: left;
                }
                .timeline-item.right .timeline-content {
                    float: right;
                }
                .timeline-year {
                    font-family: var(--font-mono);
                    color: var(--accent-primary);
                    font-size: 1.25rem;
                    font-weight: 700;
                    margin-bottom: 0.5rem;
                }
                @media (max-width: 768px) {
                    .timeline-badge { left: 20px; }
                    .timeline-content { width: 85%; float: right !important; }
                    /* Adjust vertical line */
                    div[style*="left: 50%"] { left: 20px !important; }
                }
            </style>
            
            <!-- Timeline Item 1 (Gründung) -->
            <div class="timeline-item left animate-on-scroll">
                <div class="timeline-badge"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2024</div>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem;">Gründung & Erste Schritte</h3>
                    <p style="font-size: 0.95rem; margin: 0;">Gründung von NEXUS Esports durch eine Gruppe ambitionierter eSports-Enthusiasten. Erstes lokales League of Legends Team.</p>
                </div>
            </div>

            <!-- Timeline Item 2 (Expansion) -->
            <div class="timeline-item right animate-on-scroll">
                <div class="timeline-badge" style="border-color: var(--accent-secondary); box-shadow: 0 0 10px var(--accent-secondary);"></div>
                <div class="timeline-content" style="border-color: rgba(0, 128, 255, 0.1);">
                    <div class="timeline-year" style="color: var(--accent-secondary);">2025</div>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem;">Erste Europäische Titel</h3>
                    <p style="font-size: 0.95rem; margin: 0;">Aufnahme des Valorant-Teams und sensationeller Einzug in die europäische Challenger League. Razer wird Hauptsponsor.</p>
                </div>
            </div>

            <!-- Timeline Item 3 (Heutiger Stand) -->
            <div class="timeline-item left animate-on-scroll">
                <div class="timeline-badge"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2026</div>
                    <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem;">Globales Roster & VCT Finals</h3>
                    <p style="font-size: 0.95rem; margin: 0;">Expansion in CS2 und Rocket League. Bau des hochmodernen NEXUS HQ Gaming-Hauses in Berlin und VCT Champions Finale.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Achievements / Counter Section -->
<section class="py-section">
    <div class="container">
        <div class="text-center animate-on-scroll">
            <h2 class="section-title">Erfolge in Zahlen</h2>
        </div>
        
        <div class="grid grid-4">
            <div class="card animate-on-scroll animate-delay-100">
                <div class="stat-counter">
                    <div class="stat-number" data-target="25" data-suffix="K">0</div>
                    <div class="stat-label">Gespielte Stunden</div>
                </div>
            </div>
            
            <div class="card animate-on-scroll animate-delay-200">
                <div class="stat-counter">
                    <div class="stat-number" data-target="150" data-suffix="+">0</div>
                    <div class="stat-label">Turnier-Teilnahmen</div>
                </div>
            </div>
            
            <div class="card animate-on-scroll animate-delay-300">
                <div class="stat-counter">
                    <div class="stat-number" data-target="15" data-suffix="">0</div>
                    <div class="stat-label">Gold-Pokale</div>
                </div>
            </div>
            
            <div class="card animate-on-scroll animate-delay-400">
                <div class="stat-counter">
                    <div class="stat-number" data-target="80" data-suffix="k">0</div>
                    <div class="stat-label">Social Media Fans</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Philosophie Section -->
<section class="py-section" style="background-color: var(--bg-secondary); border-top: 1px solid rgba(255, 255, 255, 0.05);">
    <div class="container">
        <div class="grid grid-2" style="align-items: center; gap: 40px;">
            <div class="animate-on-scroll" style="position: relative; height: 300px; background-color: var(--bg-primary); border-radius: 8px; border: 1px solid rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center;">
                <div style="font-family: var(--font-mono); color: var(--accent-primary); font-size: 6rem; position: absolute; top: 10px; left: 30px; opacity: 0.1; line-height: 1;">&ldquo;</div>
                <p style="font-family: var(--font-heading); font-size: 1.5rem; text-align: center; max-width: 80%; line-height: 1.4; color: #ffffff;">
                    DISZIPLIN & HYPER-FOCUS FÜHREN ZUM ERFOLG.
                </p>
                <div style="font-family: var(--font-mono); color: var(--accent-primary); font-size: 6rem; position: absolute; bottom: -30px; right: 30px; opacity: 0.1; line-height: 1;">&rdquo;</div>
            </div>
            
            <div class="animate-on-scroll">
                <h2 class="section-title">Unsere Team-Philosophie</h2>
                <p style="font-size: 1.1rem; line-height: 1.7; margin-bottom: 1.5rem;">
                    Erfolg im eSport entsteht nicht nur durch rohe Mechanik oder Aiming. Es ist ein ganzheitlicher Prozess. Unsere Spieler werden physisch und mental trainiert, um im entscheidenden Moment absolute Höchstleistung bringen zu können.
                </p>
                <ul style="padding-left: 20px; list-style-type: square; color: var(--text-secondary); line-height: 1.8;">
                    <li style="margin-bottom: 0.5rem;"><strong style="color: #ffffff;">Gesunder Lebensstil:</strong> Ausgewogene Ernährung und körperlicher Ausgleich sind Pflicht.</li>
                    <li style="margin-bottom: 0.5rem;"><strong style="color: #ffffff;">Mentales Training:</strong> Stressbewältigung und Fokus-Training mit Sportpsychologen.</li>
                    <li style="margin-bottom: 0.5rem;"><strong style="color: #ffffff;">Datenanalyse:</strong> Gründliche Review von Replays und statistische Fehleranalyse.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php 
require_once 'includes/footer.php'; 
?>
