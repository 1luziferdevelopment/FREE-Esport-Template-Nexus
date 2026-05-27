<?php
$custom_page_title = 'Components - Alerts';
$include_components_js = true;
require_once 'includes/header.php';

$alertTypes = [
    ['class' => 'alert-primary', 'label' => 'Primary'],
    ['class' => 'alert-success', 'label' => 'Success'],
    ['class' => 'alert-info', 'label' => 'Info'],
    ['class' => 'alert-warning', 'label' => 'Warning'],
    ['class' => 'alert-danger', 'label' => 'Danger']
];
?>

<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Alerts</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">Systemmeldungen mit und ohne Close</p>
    </div>
</section>

<section class="py-section">
    <div class="container component-stack">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a><span class="separator">&gt;</span>
            <a href="components.php">Components</a><span class="separator">&gt;</span>
            <span class="current">Alerts</span>
        </nav>

        <article class="card-glass component-stack">
            <h2 class="section-title" style="margin-bottom: 1rem;">Statisch</h2>
            <?php foreach ($alertTypes as $type): ?>
                <div class="alert <?php echo $type['class']; ?>">
                    <span class="alert-icon">●</span>
                    <div><strong><?php echo $type['label']; ?>:</strong> Diese Meldung bleibt bestehen.</div>
                </div>
            <?php endforeach; ?>
        </article>

        <article class="card-glass component-stack">
            <h2 class="section-title" style="margin-bottom: 1rem;">Dismissible</h2>
            <?php foreach ($alertTypes as $type): ?>
                <div class="alert alert-dismissible <?php echo $type['class']; ?>">
                    <span class="alert-icon">●</span>
                    <div><strong><?php echo $type['label']; ?>:</strong> Klick auf X entfernt dieses Element aus dem DOM.</div>
                    <button class="alert-close" type="button" aria-label="Alert schliessen">×</button>
                </div>
            <?php endforeach; ?>
        </article>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
