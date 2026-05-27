<?php
$custom_page_title = 'Components - Badges';
$include_components_js = true;
require_once 'includes/header.php';

$sizeClasses = ['badge-sm' => 'S', '' => 'M', 'badge-lg' => 'L'];
$colorClasses = ['badge-primary' => 'Primary', 'badge-success' => 'Success', 'badge-info' => 'Info', 'badge-warning' => 'Warning', 'badge-danger' => 'Danger'];
$formClasses = ['' => 'Rounded', 'badge-pill' => 'Pill', 'badge-square' => 'Square'];
?>

<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Badges</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">Groessen, Farben, Formen und Outline</p>
    </div>
</section>

<section class="py-section">
    <div class="container component-stack">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a><span class="separator">&gt;</span>
            <a href="components.php">Components</a><span class="separator">&gt;</span>
            <span class="current">Badges</span>
        </nav>

        <article class="card-glass component-stack">
            <h2 class="section-title" style="margin-bottom: 1rem;">Solid Matrix</h2>
            <?php foreach ($sizeClasses as $sizeClass => $sizeLabel): ?>
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
                    <span style="min-width: 30px; color: var(--text-secondary);">Size <?php echo $sizeLabel; ?></span>
                    <?php foreach ($colorClasses as $colorClass => $colorLabel): ?>
                        <?php foreach ($formClasses as $formClass => $formLabel): ?>
                            <span class="badge <?php echo trim($sizeClass . ' ' . $colorClass . ' ' . $formClass); ?>"><?php echo $colorLabel . ' ' . $formLabel; ?></span>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </article>

        <article class="card-glass component-stack">
            <h2 class="section-title" style="margin-bottom: 1rem;">Outline Varianten</h2>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <span class="badge badge-outline-primary">Outline Primary</span>
                <span class="badge badge-outline-success">Outline Success</span>
                <span class="badge badge-outline-info">Outline Info</span>
                <span class="badge badge-outline-warning">Outline Warning</span>
                <span class="badge badge-outline-danger">Outline Danger</span>
            </div>
        </article>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
