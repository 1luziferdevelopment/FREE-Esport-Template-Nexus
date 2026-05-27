<?php
$custom_page_title = 'Components';
$include_components_js = true;
require_once 'includes/header.php';

$component_pages = [
    ['file' => 'component-buttons.php', 'title' => 'Buttons', 'desc' => 'Groessen, Farben, Groups und Dropdowns.'],
    ['file' => 'component-pagination.php', 'title' => 'Pagination', 'desc' => 'Seitennavigation mit aktiven und disabled States.'],
    ['file' => 'component-progress.php', 'title' => 'Progress Bars', 'desc' => 'Vier Varianten inklusive Animation.'],
    ['file' => 'component-accordion.php', 'title' => 'Accordion', 'desc' => 'Exclusive und Multi Modi.'],
    ['file' => 'component-tabs.php', 'title' => 'Tabs', 'desc' => 'Scrollbare Tabs mit Panel-Wechsel.'],
    ['file' => 'component-badges.php', 'title' => 'Badges', 'desc' => 'Groessen, Farben, Formen und Outline.'],
    ['file' => 'component-alerts.php', 'title' => 'Alerts', 'desc' => 'Status-Alerts, auch dismissible.'],
    ['file' => 'component-changelog.php', 'title' => 'Changelog', 'desc' => 'Timeline fuer Releases und Aenderungen.'],
    ['file' => 'component-modal.php', 'title' => 'Modal', 'desc' => 'Dialog mit Fokus-Trap und Overlay-Close.'],
    ['file' => 'component-cards.php', 'title' => 'Cards', 'desc' => 'Standard und Glassmorphism Karten.'],
    ['file' => 'component-tables.php', 'title' => 'Tables', 'desc' => 'Sortierbare Datentabelle und Highlighting.']
];
?>

<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center;">
    <div class="container animate-on-scroll">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Component Showcase</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">
            Alle UI-Elemente im NEXUS Design System
        </p>
    </div>
</section>

<section class="py-section">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a>
            <span class="separator">&gt;</span>
            <span class="current">Components</span>
        </nav>

        <div class="component-grid">
            <?php foreach ($component_pages as $item): ?>
                <article class="card-glass animate-on-scroll">
                    <h3 style="font-size: 1.1rem; margin-bottom: 0.7rem;"><?php echo $item['title']; ?></h3>
                    <p style="margin-bottom: 1rem;"><?php echo $item['desc']; ?></p>
                    <a class="btn btn-outline btn-sm" href="<?php echo $item['file']; ?>">Showcase oeffnen</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
