<?php
$custom_page_title = 'Components - Modal';
$include_components_js = true;
require_once 'includes/header.php';
?>

<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Modal</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">Dialog mit Fokus-Trap und mehreren Close-Wege</p>
    </div>
</section>

<section class="py-section">
    <div class="container component-stack">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a><span class="separator">&gt;</span>
            <a href="components.php">Components</a><span class="separator">&gt;</span>
            <span class="current">Modal</span>
        </nav>

        <article class="card-glass">
            <h2 class="section-title" style="margin-bottom: 1rem;">Demo</h2>
            <p>Klicke den Trigger, um das Modal zu oeffnen. Schliessen ist moeglich per X, Overlay-Klick oder Escape.</p>
            <button id="open-modal-demo" class="btn btn-primary" data-modal-open="component-modal-demo" type="button">Modal oeffnen</button>
        </article>
    </div>
</section>

<div id="component-modal-demo" class="modal-overlay" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modal-title-demo">
    <div class="modal-container">
        <div class="modal-header">
            <h3 id="modal-title-demo" class="modal-title">Turnier-Anmeldung bestaetigen</h3>
            <button class="modal-close" type="button" data-modal-close aria-label="Modal schliessen">×</button>
        </div>
        <div class="modal-body">
            <p>Dieses Modal demonstriert die Design- und Accessibility-Anforderungen der Component Library.</p>
            <p>Tab-Navigation bleibt innerhalb des Dialogs, bis das Modal geschlossen wird.</p>
            <input type="text" placeholder="Team-Name" style="width: 100%; margin-bottom: 0.75rem; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); color: var(--text-primary); border-radius: 6px; padding: 0.65rem;">
            <input type="email" placeholder="Manager E-Mail" style="width: 100%; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); color: var(--text-primary); border-radius: 6px; padding: 0.65rem;">
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline btn-sm" type="button" data-modal-close>Abbrechen</button>
            <button class="btn btn-success btn-sm" type="button">Speichern</button>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
