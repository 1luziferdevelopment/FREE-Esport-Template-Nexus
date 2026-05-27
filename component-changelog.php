<?php
$custom_page_title = 'Components - Changelog';
$include_components_js = true;
require_once 'includes/header.php';
?>

<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Changelog</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">Timeline fuer Releases und Aenderungen</p>
    </div>
</section>

<section class="py-section">
    <div class="container component-stack">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a><span class="separator">&gt;</span>
            <a href="components.php">Components</a><span class="separator">&gt;</span>
            <span class="current">Changelog</span>
        </nav>

        <article class="card-glass">
            <div class="changelog">
                <div class="changelog-entry">
                    <span class="changelog-version">v3.2.0</span>
                    <span class="changelog-date">2026-05-27</span>
                    <div class="changelog-type type-added">Added</div>
                    <ul class="changelog-list">
                        <li>Neue Component-Showcase Seiten fuer Buttons, Alerts und Modal.</li>
                        <li>Neues js/components.js fuer wiederverwendbare Interaktionen.</li>
                    </ul>
                    <div class="changelog-type type-changed">Changed</div>
                    <ul class="changelog-list">
                        <li>Footer kann components.js nun bedingt einbinden.</li>
                    </ul>
                </div>

                <div class="changelog-entry">
                    <span class="changelog-version">v3.1.0</span>
                    <span class="changelog-date">2026-05-26</span>
                    <div class="changelog-type type-fixed">Fixed</div>
                    <ul class="changelog-list">
                        <li>Sortierlogik in Tabellen fuer numerische Werte stabilisiert.</li>
                        <li>Konsistente Breadcrumb-Struktur fuer Detailseiten.</li>
                    </ul>
                </div>

                <div class="changelog-entry">
                    <span class="changelog-version">v3.0.0</span>
                    <span class="changelog-date">2026-05-25</span>
                    <div class="changelog-type type-removed">Removed</div>
                    <ul class="changelog-list">
                        <li>Veraltete Legacy-Widgets aus altem Prototyp entfernt.</li>
                    </ul>
                    <div class="changelog-type type-added">Added</div>
                    <ul class="changelog-list">
                        <li>Neue Basis fuer Team-, Match- und News-Detailseiten.</li>
                    </ul>
                </div>
            </div>
        </article>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
