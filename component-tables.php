<?php
$custom_page_title = 'Components - Tables';
$include_components_js = true;
require_once 'includes/header.php';
?>

<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Tables</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">Responsive Data Tables mit Sorting</p>
    </div>
</section>

<section class="py-section">
    <div class="container component-stack">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a><span class="separator">&gt;</span>
            <a href="components.php">Components</a><span class="separator">&gt;</span>
            <span class="current">Tables</span>
        </nav>

        <article class="card-glass">
            <h2 class="section-title" style="margin-bottom: 1rem;">Data Table</h2>
            <div class="data-table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="sortable-header" data-sort-type="text">Team</th>
                            <th class="sortable-header" data-sort-type="numeric">Wins</th>
                            <th class="sortable-header" data-sort-type="numeric">Losses</th>
                            <th class="sortable-header" data-sort-type="numeric">KDA</th>
                            <th class="sortable-header" data-sort-type="numeric">ADR</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="highlighted">
                            <td class="team-cell"><a href="#">NEXUS</a></td>
                            <td>12</td>
                            <td>3</td>
                            <td>1.42</td>
                            <td>158</td>
                        </tr>
                        <tr>
                            <td class="team-cell"><a href="#">Phoenix</a></td>
                            <td>10</td>
                            <td>5</td>
                            <td>1.21</td>
                            <td>144</td>
                        </tr>
                        <tr>
                            <td class="team-cell"><a href="#">Titan Core</a></td>
                            <td>8</td>
                            <td>7</td>
                            <td>1.11</td>
                            <td>137</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p style="margin-bottom: 0;">Sortierung ueber klickbare Header, inklusive numerischer Spalten.</p>
        </article>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
