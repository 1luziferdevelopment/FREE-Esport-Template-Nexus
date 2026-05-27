<?php
$custom_page_title = 'Components - Progress Bars';
$include_components_js = true;
require_once 'includes/header.php';
?>

<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Progress Bars</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">Vier Varianten fuer Status und Performance</p>
    </div>
</section>

<section class="py-section">
    <div class="container component-stack">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a><span class="separator">&gt;</span>
            <a href="components.php">Components</a><span class="separator">&gt;</span>
            <span class="current">Progress Bars</span>
        </nav>

        <article class="card-glass component-stack">
            <h2 class="section-title" style="margin-bottom: 1rem;">1) Einfarbig</h2>
            <div>
                <p style="margin-bottom: 0.4rem;">Primary 72%</p>
                <div class="progress"><div class="progress-bar bg-primary" style="width: 72%;"></div></div>
            </div>
            <div>
                <p style="margin-bottom: 0.4rem;">Success 64%</p>
                <div class="progress"><div class="progress-bar bg-success" style="width: 64%;"></div></div>
            </div>
            <div>
                <p style="margin-bottom: 0.4rem;">Info 58%</p>
                <div class="progress"><div class="progress-bar bg-info" style="width: 58%;"></div></div>
            </div>
            <div>
                <p style="margin-bottom: 0.4rem;">Warning 48%</p>
                <div class="progress"><div class="progress-bar bg-warning" style="width: 48%;"></div></div>
            </div>
            <div>
                <p style="margin-bottom: 0.4rem;">Danger 31%</p>
                <div class="progress"><div class="progress-bar bg-danger" style="width: 31%;"></div></div>
            </div>
        </article>

        <article class="card-glass component-stack">
            <h2 class="section-title" style="margin-bottom: 1rem;">2) Segmentiert</h2>
            <div class="progress-segmented" aria-label="Segmented progress">
                <span class="segment bg-success" style="width: 40%;"></span>
                <span class="segment bg-warning" style="width: 35%;"></span>
                <span class="segment bg-danger" style="width: 25%;"></span>
            </div>
            <p style="margin: 0;">40% Core | 35% Utility | 25% Risk</p>
        </article>

        <article class="card-glass component-stack">
            <h2 class="section-title" style="margin-bottom: 1rem;">3) Styled Gaming</h2>
            <div class="progress-styled"><div class="progress-bar bg-primary" style="width: 83%;"></div></div>
        </article>

        <article class="card-glass component-stack">
            <h2 class="section-title" style="margin-bottom: 1rem;">4) Animiert</h2>
            <div class="progress"><div class="progress-bar progress-animated bg-success" data-value="76%"></div></div>
            <div class="progress"><div class="progress-bar progress-animated bg-info" data-value="52%"></div></div>
        </article>

        <article class="card-glass">
            <h2 class="section-title" style="margin-bottom: 1rem;">Bestehende Stat-Bar</h2>
            <div class="stat-comparison-bar">
                <div class="stat-bar-labels">
                    <span class="stat-bar-title">Map Control</span>
                    <span><span class="stat-bar-val-left">61</span> : <span class="stat-bar-val-right">39</span></span>
                </div>
                <div class="stat-bar-track">
                    <div class="stat-bar-fill-left" style="width: 61%;" data-width="61%"></div>
                    <div class="stat-bar-fill-right" style="width: 39%;" data-width="39%"></div>
                </div>
            </div>
        </article>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
