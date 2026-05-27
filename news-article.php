<?php
$requested_slug = strtolower((string)($_GET['slug'] ?? 'nexus-vct-finale-2026'));
$article_slug = preg_replace('/[^a-z0-9-]/', '', $requested_slug);

$articles = [
    'nexus-vct-finale-2026' => [
        'title' => 'NEXUS zieht ins VCT Finale 2026 ein',
        'category' => 'Turniere',
        'date' => '27.05.2026',
        'reading_time' => '8 Min',
        'author_name' => 'Jonas Richter',
        'author_role' => 'Esports Editor',
        'author_bio' => 'Jonas berichtet seit 8 Jahren ueber kompetitive Shooter und begleitet NEXUS seit der ersten VCT-Quali.',
        'toc' => [
            ['id' => 'road', 'label' => 'Road to Finals'],
            ['id' => 'map-analysis', 'label' => 'Map Analyse'],
            ['id' => 'player-quotes', 'label' => 'Stimmen der Spieler'],
            ['id' => 'next-steps', 'label' => 'Naechste Schritte']
        ],
        'tags' => ['VCT', 'VALORANT', 'NEXUS', 'Playoffs']
    ],
    'bootcamp-berlin-2026' => [
        'title' => 'Bootcamp Berlin: 10 Tage zwischen Theorie und Scrims',
        'category' => 'Behind the Scenes',
        'date' => '20.05.2026',
        'reading_time' => '6 Min',
        'author_name' => 'Mira Hein',
        'author_role' => 'Team Manager',
        'author_bio' => 'Mira verantwortet Organisation und Team-Operations bei NEXUS und begleitet alle internationalen Reisen.',
        'toc' => [
            ['id' => 'setup', 'label' => 'Setup'],
            ['id' => 'routine', 'label' => 'Tagesroutine'],
            ['id' => 'review', 'label' => 'Review-Prozess'],
            ['id' => 'outlook', 'label' => 'Ausblick']
        ],
        'tags' => ['Bootcamp', 'Training', 'Berlin']
    ]
];

if (!isset($articles[$article_slug])) {
    $article_slug = 'nexus-vct-finale-2026';
}

$article = $articles[$article_slug];
$custom_page_title = $article['title'];

require_once 'includes/header.php';
?>

<section class="article-hero-banner">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a>
            <span class="separator">&gt;</span>
            <a href="news.php">News</a>
            <span class="separator">&gt;</span>
            <span class="current"><?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?></span>
        </nav>

        <div class="article-hero-content">
            <div class="article-meta">
                <span class="tag"><?php echo htmlspecialchars($article['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span><?php echo htmlspecialchars($article['date'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span><?php echo htmlspecialchars($article['reading_time'], ENT_QUOTES, 'UTF-8'); ?> Lesezeit</span>
            </div>
            <h1 class="article-headline"><?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?></h1>

            <div class="article-author-info">
                <div class="author-avatar"></div>
                <div class="author-name-role">
                    <span class="author-name"><?php echo htmlspecialchars($article['author_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="author-role"><?php echo htmlspecialchars($article['author_role'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-section">
    <div class="container article-body-layout">
        <article class="article-content animate-on-scroll">
            <h2 id="road">Road to Finals</h2>
            <p>Nach einem durchwachsenen Start in die Gruppenphase hat sich NEXUS ueber drei Wochen stabil verbessert. Besonders die Mid-Round Calls und die Synergy zwischen Initiator und Duelist haben den Unterschied gegen Top-Teams gemacht.</p>
            <blockquote>
                <p>Wir haben in den letzten zwei Wochen unser Tempo komplett neu kalibriert. Jeder weiss jetzt exakt, wann wir Risiko nehmen und wann wir resetten.</p>
            </blockquote>

            <h2 id="map-analysis">Map Analyse</h2>
            <p>Auf Ascent dominierte NEXUS mit fruehem Mid Control und hohem Utility-Value. Auf Bind zeigte der Gegner staerkere Trap-Rotations. Die Entscheidungsmap Lotus ging dank besserem Economy-Management klar an NEXUS.</p>
            <figure>
                <svg width="100%" height="280" viewBox="0 0 900 280" xmlns="http://www.w3.org/2000/svg" style="background:#0b0b12;">
                    <rect width="900" height="280" fill="#0f0f17"/>
                    <polyline points="80,220 180,180 280,190 380,150 480,140 580,100 680,90 780,70" fill="none" stroke="#00f0ff" stroke-width="4"/>
                    <text x="80" y="250" fill="#8888a0" font-size="12">M1</text>
                    <text x="380" y="250" fill="#8888a0" font-size="12">M4</text>
                    <text x="780" y="250" fill="#8888a0" font-size="12">M8</text>
                </svg>
                <figcaption>Performance-Kurve der letzten acht offiziellen Matches.</figcaption>
            </figure>

            <div class="info-box">
                <div class="info-box-title">Wichtig</div>
                <p style="margin-bottom:0;">Das Finale startet am 31.05.2026 um 19:00 CEST. Alle Updates gibt es live auf unseren Social-Kanaelen.</p>
            </div>

            <h3 id="player-quotes">Stimmen der Spieler</h3>
            <p>Apex betont die Ruhe in hektischen Situationen als Schluessel zum Erfolg. Chronos spricht ueber verbesserte Utility-Chains und die hohe Disziplin in Reviews.</p>

            <h3 id="next-steps">Naechste Schritte</h3>
            <p>Das Team reist zwei Tage vor dem Finale an. Geplant sind Light-Scrims, Setup-Checks und Media-Day. Ziel ist ein kontrollierter, fokussierter Einstieg ohne Overload.</p>

            <div class="article-tags">
                <?php foreach ($article['tags'] as $tag): ?>
                    <a href="news.php" class="tag"><?php echo htmlspecialchars($tag, ENT_QUOTES, 'UTF-8'); ?></a>
                <?php endforeach; ?>
            </div>

            <div class="share-buttons-container">
                <span class="share-label">Teilen</span>
                <div class="share-buttons">
                    <button class="share-btn" data-share="x" aria-label="Auf X teilen">X</button>
                    <button class="share-btn" data-share="discord" aria-label="Auf Discord teilen">D</button>
                    <button class="share-btn" data-share="reddit" aria-label="Auf Reddit teilen">R</button>
                    <button class="share-btn" data-share="copy" aria-label="Link kopieren">Copy</button>
                </div>
            </div>

            <section class="author-bio-card author-bio-box">
                <div class="author-bio-avatar"></div>
                <div class="author-bio-content">
                    <div class="author-bio-name"><?php echo htmlspecialchars($article['author_name'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <p class="author-bio-text" style="margin-bottom:0.5rem;"><?php echo htmlspecialchars($article['author_bio'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <div class="social-icons">
                        <a href="#" class="social-link" aria-label="X">X</a>
                        <a href="#" class="social-link" aria-label="Twitch">T</a>
                        <a href="#" class="social-link" aria-label="YouTube">Y</a>
                    </div>
                </div>
            </section>
        </article>

        <aside class="article-sidebar animate-on-scroll">
            <div class="sidebar-widget">
                <h3 class="widget-title">Inhalt</h3>
                <ul class="article-toc">
                    <?php foreach ($article['toc'] as $entry): ?>
                        <li><a href="#<?php echo htmlspecialchars($entry['id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($entry['label'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="sidebar-widget">
                <h3 class="widget-title">Schnellzugriff</h3>
                <a href="matches.php" class="btn btn-outline" style="width:100%; padding:0.65rem 1rem;">Matches</a>
            </div>
        </aside>
    </div>
</section>

<section class="py-section" style="padding-top: 0;">
    <div class="container related-articles animate-on-scroll">
        <h2 class="section-title">Verwandte Artikel</h2>
        <div class="news-grid">
            <article class="news-card">
                <div class="news-card-img-wrap"><span class="news-card-category tag">Roster</span><svg width="100%" height="200" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#12121a"/></svg></div>
                <div class="news-card-body">
                    <h3 class="news-card-title"><a href="news-article.php?slug=bootcamp-berlin-2026">Bootcamp Berlin: 10 Tage Fokus</a></h3>
                    <p class="news-card-text">Einblick in Training, Reviews und Vorbereitung aufs Finale.</p>
                </div>
            </article>
            <article class="news-card">
                <div class="news-card-img-wrap"><span class="news-card-category tag">Turniere</span><svg width="100%" height="200" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#12121a"/></svg></div>
                <div class="news-card-body">
                    <h3 class="news-card-title"><a href="news.php">Map Veto Analyse gegen Apex</a></h3>
                    <p class="news-card-text">Welche Picks und Bans das Finale entscheiden koennten.</p>
                </div>
            </article>
            <article class="news-card">
                <div class="news-card-img-wrap"><span class="news-card-category tag">Ankuendigungen</span><svg width="100%" height="200" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#12121a"/></svg></div>
                <div class="news-card-body">
                    <h3 class="news-card-title"><a href="news.php">Public Viewing in Berlin</a></h3>
                    <p class="news-card-text">Alle Infos zu Tickets, Einlass und Community-Aktionen.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const shareButtons = document.querySelectorAll('.share-btn');
    const pageUrl = window.location.href;
    const title = document.title;

    shareButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const type = button.getAttribute('data-share');
            if (type === 'copy') {
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(pageUrl);
                    button.textContent = 'Copied';
                    setTimeout(() => {
                        button.textContent = 'Copy';
                    }, 1200);
                }
                return;
            }

            const encodedUrl = encodeURIComponent(pageUrl);
            const encodedTitle = encodeURIComponent(title);
            let target = '';

            if (type === 'x') {
                target = `https://twitter.com/intent/tweet?text=${encodedTitle}&url=${encodedUrl}`;
            } else if (type === 'reddit') {
                target = `https://www.reddit.com/submit?url=${encodedUrl}&title=${encodedTitle}`;
            } else if (type === 'discord') {
                target = `https://discord.com/channels/@me`;
            }

            if (target) {
                window.open(target, '_blank', 'noopener,noreferrer');
            }
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
