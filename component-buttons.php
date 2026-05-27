<?php
$custom_page_title = 'Components - Buttons';
$include_components_js = true;
require_once 'includes/header.php';

$solid_classes = ['btn-primary', 'btn-success', 'btn-info', 'btn-warning', 'btn-danger'];
$outline_classes = ['btn-outline', 'btn-outline-success', 'btn-outline-info', 'btn-outline-warning', 'btn-outline-danger'];
$sizes = ['btn-sm' => 'Small', '' => 'Default', 'btn-lg' => 'Large'];
?>

<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Buttons</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">Groessen, Farben und Interaktionen</p>
    </div>
</section>

<section class="py-section">
    <div class="container component-stack">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a><span class="separator">&gt;</span>
            <a href="components.php">Components</a><span class="separator">&gt;</span>
            <span class="current">Buttons</span>
        </nav>

        <article class="card-glass">
            <h2 class="section-title" style="margin-bottom: 1rem;">Solid Varianten</h2>
            <?php foreach ($sizes as $sizeClass => $sizeLabel): ?>
                <p style="margin-bottom: 0.5rem;"><?php echo $sizeLabel; ?></p>
                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem;">
                    <?php foreach ($solid_classes as $class): ?>
                        <button class="btn <?php echo $class . ($sizeClass !== '' ? ' ' . $sizeClass : ''); ?>"><?php echo str_replace('btn-', '', $class); ?></button>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </article>

        <article class="card-glass">
            <h2 class="section-title" style="margin-bottom: 1rem;">Outline Varianten</h2>
            <?php foreach ($sizes as $sizeClass => $sizeLabel): ?>
                <p style="margin-bottom: 0.5rem;"><?php echo $sizeLabel; ?></p>
                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem;">
                    <?php foreach ($outline_classes as $class): ?>
                        <button class="btn <?php echo $class . ($sizeClass !== '' ? ' ' . $sizeClass : ''); ?>"><?php echo str_replace(['btn-outline-', 'btn-outline'], ['outline ', 'outline'], $class); ?></button>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </article>

        <article class="card-glass">
            <h2 class="section-title" style="margin-bottom: 1rem;">Button Group und Dropdown</h2>
            <div style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; margin-bottom: 1rem;">
                <div class="btn-group">
                    <button class="btn btn-primary btn-sm">Overview</button>
                    <button class="btn btn-secondary btn-sm">Stats</button>
                    <button class="btn btn-success btn-sm">Export</button>
                </div>
                <div class="dropdown">
                    <button id="btn-dropdown-menu" class="btn btn-info btn-dropdown btn-sm" data-dropdown-target="btn-dropdown-menu">Actions <span aria-hidden="true">▾</span></button>
                    <div class="dropdown-menu" role="menu" aria-label="Button actions">
                        <button class="dropdown-item" type="button">Edit</button>
                        <button class="dropdown-item" type="button">Duplicate</button>
                        <button class="dropdown-item" type="button">Archive</button>
                    </div>
                </div>
            </div>
            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                <button class="btn btn-primary btn-sm" disabled style="opacity: 0.5; cursor: not-allowed;">Disabled</button>
                <button class="btn btn-outline btn-sm">Hover me</button>
            </div>
        </article>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
