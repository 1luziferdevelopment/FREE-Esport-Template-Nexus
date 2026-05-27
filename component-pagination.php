<?php
$custom_page_title = 'Components - Pagination';
$include_components_js = true;
require_once 'includes/header.php';
?>

<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Pagination</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">Navigation fuer lange Listen</p>
    </div>
</section>

<section class="py-section">
    <div class="container component-stack">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a><span class="separator">&gt;</span>
            <a href="components.php">Components</a><span class="separator">&gt;</span>
            <span class="current">Pagination</span>
        </nav>

        <article class="card-glass">
            <h2 class="section-title" style="margin-bottom: 1rem;">Standard</h2>
            <ul class="pagination">
                <li class="page-item disabled"><span class="page-link">«</span></li>
                <li class="page-item disabled"><span class="page-link">‹</span></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">4</a></li>
                <li class="page-item"><a class="page-link" href="#">›</a></li>
                <li class="page-item"><a class="page-link" href="#">»</a></li>
            </ul>
        </article>

        <article class="card-glass">
            <h2 class="section-title" style="margin-bottom: 1rem;">Kompakt</h2>
            <ul class="pagination">
                <li class="page-item"><a class="page-link btn-sm" href="#">‹</a></li>
                <li class="page-item"><a class="page-link btn-sm" href="#">5</a></li>
                <li class="page-item active"><a class="page-link btn-sm" href="#">6</a></li>
                <li class="page-item"><a class="page-link btn-sm" href="#">7</a></li>
                <li class="page-item"><a class="page-link btn-sm" href="#">›</a></li>
            </ul>
        </article>

        <article class="card-glass">
            <h2 class="section-title" style="margin-bottom: 1rem;">Large</h2>
            <ul class="pagination">
                <li class="page-item"><a class="page-link btn-lg" href="#">«</a></li>
                <li class="page-item"><a class="page-link btn-lg" href="#">1</a></li>
                <li class="page-item active"><a class="page-link btn-lg" href="#">2</a></li>
                <li class="page-item"><a class="page-link btn-lg" href="#">3</a></li>
                <li class="page-item"><a class="page-link btn-lg" href="#">»</a></li>
            </ul>
        </article>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
