<?php
$custom_page_title = 'Components - Accordion';
$include_components_js = true;
require_once 'includes/header.php';
?>

<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Accordion</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">Exclusive und Multi Modus</p>
    </div>
</section>

<section class="py-section">
    <div class="container component-stack">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a><span class="separator">&gt;</span>
            <a href="components.php">Components</a><span class="separator">&gt;</span>
            <span class="current">Accordion</span>
        </nav>

        <article class="card-glass component-stack">
            <h2 class="section-title" style="margin-bottom: 1rem;">Exclusive</h2>
            <div class="accordion accordion-exclusive">
                <div class="accordion-item is-open">
                    <button class="accordion-header" type="button">Match Setup <span class="accordion-icon">▾</span></button>
                    <div class="accordion-body" style="max-height: 120px;"><div class="accordion-body-inner">Nur ein Panel gleichzeitig offen. Perfekt fuer FAQ oder kompakte Settings.</div></div>
                </div>
                <div class="accordion-item">
                    <button class="accordion-header" type="button">Observer Layout <span class="accordion-icon">▾</span></button>
                    <div class="accordion-body"><div class="accordion-body-inner">Beim Oeffnen schliesst das zuvor geoeffnete Item automatisch.</div></div>
                </div>
                <div class="accordion-item">
                    <button class="accordion-header" type="button">Broadcast Overlay <span class="accordion-icon">▾</span></button>
                    <div class="accordion-body"><div class="accordion-body-inner">Das Verhalten wird komplett ueber js/components.js gesteuert.</div></div>
                </div>
            </div>
        </article>

        <article class="card-glass component-stack">
            <h2 class="section-title" style="margin-bottom: 1rem;">Multi</h2>
            <div class="accordion accordion-multi">
                <div class="accordion-item">
                    <button class="accordion-header" type="button">KPI - Team <span class="accordion-icon">▾</span></button>
                    <div class="accordion-body"><div class="accordion-body-inner">Mehrere Bereiche koennen gleichzeitig sichtbar bleiben.</div></div>
                </div>
                <div class="accordion-item">
                    <button class="accordion-header" type="button">KPI - Spieler <span class="accordion-icon">▾</span></button>
                    <div class="accordion-body"><div class="accordion-body-inner">Ideal fuer Dashboard-Masken mit mehreren offenen Sektionen.</div></div>
                </div>
                <div class="accordion-item">
                    <button class="accordion-header" type="button">KPI - Maps <span class="accordion-icon">▾</span></button>
                    <div class="accordion-body"><div class="accordion-body-inner">Smoothes max-height Transition fuer ruhige Interaktion.</div></div>
                </div>
            </div>
        </article>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
