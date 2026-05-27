<?php
$custom_page_title = 'Components - Cards';
$include_components_js = true;
require_once 'includes/header.php';
?>

<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Cards</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">Bestehende Card-Komponenten im Einsatz</p>
    </div>
</section>

<section class="py-section">
    <div class="container component-stack">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a><span class="separator">&gt;</span>
            <a href="components.php">Components</a><span class="separator">&gt;</span>
            <span class="current">Cards</span>
        </nav>

        <h2 class="section-title">Card Variationen</h2>

        <div class="grid grid-2">
            <article class="card">
                <h3 style="font-size: 1.05rem;">Text Card</h3>
                <p>Standard-Karte fuer Listen, Teaser und kompakte Informationen.</p>
                <a href="#" class="btn btn-outline btn-sm">Mehr</a>
            </article>

            <article class="card-glass">
                <h3 style="font-size: 1.05rem;">Glass Card</h3>
                <p>Glassmorphism-Variante mit Blur und Neon-Hover fuer Hero-nahe Sektionen.</p>
                <a href="#" class="btn btn-primary btn-sm">Open</a>
            </article>

            <article class="card">
                <svg width="100%" height="120" xmlns="http://www.w3.org/2000/svg" style="border-radius: 8px; margin-bottom: 0.8rem; background: #1a1a2e;">
                    <rect width="100%" height="100%" fill="#12121a"></rect>
                    <text x="50%" y="50%" fill="#e8e8f0" font-family="Orbitron" font-size="14" text-anchor="middle" dominant-baseline="middle">Header Bild</text>
                </svg>
                <h3 style="font-size: 1.05rem;">Image Header</h3>
                <p>Card mit visueller Einleitung fuer News und Gallery-Entries.</p>
            </article>

            <article class="card-glass">
                <h3 style="font-size: 1.05rem; margin-bottom: 1rem;">Stats Context</h3>
                <div class="stat-counter" style="padding: 0;">
                    <div class="stat-number" data-target="87" data-suffix="%">0%</div>
                    <div class="stat-label">Win Efficiency</div>
                </div>
            </article>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
