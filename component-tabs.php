<?php
$custom_page_title = 'Components - Tabs';
$include_components_js = true;
require_once 'includes/header.php';
?>

<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Tabs</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">Scrollbare Navigation mit Content-Panels</p>
    </div>
</section>

<section class="py-section">
    <div class="container component-stack">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a><span class="separator">&gt;</span>
            <a href="components.php">Components</a><span class="separator">&gt;</span>
            <span class="current">Tabs</span>
        </nav>

        <article class="card-glass">
            <div class="tab-nav" role="tablist" aria-label="Component Tabs">
                <button class="tab-btn active" data-tab-group="component-tabs" data-tab-target="tab-overview" type="button">Overview</button>
                <button class="tab-btn" data-tab-group="component-tabs" data-tab-target="tab-performance" type="button">Performance</button>
                <button class="tab-btn" data-tab-group="component-tabs" data-tab-target="tab-analytics" type="button">Analytics</button>
                <button class="tab-btn" data-tab-group="component-tabs" data-tab-target="tab-settings" type="button">Settings</button>
            </div>

            <div id="tab-overview" class="tab-panel" data-tab-group="component-tabs" style="display: block;">
                <h3>Overview</h3>
                <p>Der aktive Tab bekommt automatisch Neon-Underline und erhoehte Opacity.</p>
            </div>
            <div id="tab-performance" class="tab-panel" data-tab-group="component-tabs" style="display: none;">
                <h3>Performance</h3>
                <p>Panelwechsel geschieht per JavaScript ueber data-tab-target Attribute.</p>
            </div>
            <div id="tab-analytics" class="tab-panel" data-tab-group="component-tabs" style="display: none;">
                <h3>Analytics</h3>
                <p>Bei vielen Tabs bleibt die Leiste horizontal scrollbar, besonders auf Mobile.</p>
            </div>
            <div id="tab-settings" class="tab-panel" data-tab-group="component-tabs" style="display: none;">
                <h3>Settings</h3>
                <p>Dieses Muster ist wiederverwendbar fuer Team-, Match- und Stat-Ansichten.</p>
            </div>
        </article>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
