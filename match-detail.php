<?php
$requested_match = strtolower((string)($_GET['match'] ?? 'nexus-vs-fenix-2026-05-25'));
$match_id = preg_replace('/[^a-z0-9-]/', '', $requested_match);

$matches = [
    'nexus-vs-fenix-2026-05-25' => [
        'title' => 'NEXUS vs Fenix Gaming',
        'league' => 'VCT EMEA',
        'stage' => 'Upper Bracket Semifinal',
        'date' => '25.05.2026 | 19:00 CEST',
        'bo' => 'BO3',
        'score' => '2:1',
        'nexus_won' => true,
        'maps' => [
            [
                'id' => 'map1',
                'name' => 'Ascent',
                'score' => '13:9',
                'result' => 'W',
                'nexus' => [
                    ['player' => 'Apex', 'slug' => 'apex', 'k' => 24, 'd' => 14, 'a' => 5, 'diff' => 10, 'kda' => 2.07, 'adr' => 171, 'hs' => '28%', 'fk' => 4, 'fd' => 1, 'kast' => '81%', 'rating' => 1.39, 'mvp' => true],
                    ['player' => 'Chronos', 'slug' => 'chronos', 'k' => 16, 'd' => 12, 'a' => 14, 'diff' => 4, 'kda' => 2.50, 'adr' => 129, 'hs' => '24%', 'fk' => 1, 'fd' => 2, 'kast' => '84%', 'rating' => 1.21],
                    ['player' => 'Nyx', 'slug' => 'nyx', 'k' => 17, 'd' => 13, 'a' => 7, 'diff' => 4, 'kda' => 1.85, 'adr' => 141, 'hs' => '22%', 'fk' => 2, 'fd' => 3, 'kast' => '79%', 'rating' => 1.17],
                    ['player' => 'Zephyr', 'slug' => 'zephyr', 'k' => 14, 'd' => 12, 'a' => 8, 'diff' => 2, 'kda' => 1.83, 'adr' => 117, 'hs' => '21%', 'fk' => 0, 'fd' => 3, 'kast' => '76%', 'rating' => 1.03],
                    ['player' => 'Ion', 'slug' => 'ion', 'k' => 11, 'd' => 14, 'a' => 10, 'diff' => -3, 'kda' => 1.50, 'adr' => 103, 'hs' => '19%', 'fk' => 1, 'fd' => 4, 'kast' => '71%', 'rating' => 0.96]
                ],
                'enemy' => [
                    ['player' => 'Riot', 'k' => 18, 'd' => 17, 'a' => 3, 'diff' => 1, 'kda' => 1.24, 'adr' => 140, 'hs' => '27%', 'fk' => 2, 'fd' => 2, 'kast' => '68%', 'rating' => 1.05],
                    ['player' => 'Blitz', 'k' => 15, 'd' => 18, 'a' => 5, 'diff' => -3, 'kda' => 1.11, 'adr' => 126, 'hs' => '23%', 'fk' => 3, 'fd' => 5, 'kast' => '64%', 'rating' => 0.98],
                    ['player' => 'Nova', 'k' => 14, 'd' => 15, 'a' => 4, 'diff' => -1, 'kda' => 1.20, 'adr' => 115, 'hs' => '19%', 'fk' => 1, 'fd' => 3, 'kast' => '65%', 'rating' => 0.94],
                    ['player' => 'Echo', 'k' => 10, 'd' => 16, 'a' => 7, 'diff' => -6, 'kda' => 1.06, 'adr' => 101, 'hs' => '16%', 'fk' => 0, 'fd' => 4, 'kast' => '61%', 'rating' => 0.86],
                    ['player' => 'Shade', 'k' => 9, 'd' => 16, 'a' => 6, 'diff' => -7, 'kda' => 0.94, 'adr' => 98, 'hs' => '18%', 'fk' => 0, 'fd' => 3, 'kast' => '59%', 'rating' => 0.82]
                ],
                'rounds' => ['W','L','W','W','L','W','W','W','L','W','L','W','W','L','W','W','L','W','W','L','W','W']
            ],
            [
                'id' => 'map2',
                'name' => 'Bind',
                'score' => '10:13',
                'result' => 'L',
                'nexus' => [
                    ['player' => 'Apex', 'slug' => 'apex', 'k' => 18, 'd' => 20, 'a' => 7, 'diff' => -2, 'kda' => 1.25, 'adr' => 139, 'hs' => '26%', 'fk' => 3, 'fd' => 5, 'kast' => '71%', 'rating' => 1.01],
                    ['player' => 'Chronos', 'slug' => 'chronos', 'k' => 14, 'd' => 18, 'a' => 10, 'diff' => -4, 'kda' => 1.33, 'adr' => 118, 'hs' => '21%', 'fk' => 1, 'fd' => 3, 'kast' => '73%', 'rating' => 0.96],
                    ['player' => 'Nyx', 'slug' => 'nyx', 'k' => 13, 'd' => 17, 'a' => 6, 'diff' => -4, 'kda' => 1.12, 'adr' => 111, 'hs' => '23%', 'fk' => 1, 'fd' => 4, 'kast' => '67%', 'rating' => 0.91],
                    ['player' => 'Zephyr', 'slug' => 'zephyr', 'k' => 10, 'd' => 16, 'a' => 8, 'diff' => -6, 'kda' => 1.12, 'adr' => 96, 'hs' => '18%', 'fk' => 0, 'fd' => 4, 'kast' => '62%', 'rating' => 0.84],
                    ['player' => 'Ion', 'slug' => 'ion', 'k' => 9, 'd' => 17, 'a' => 9, 'diff' => -8, 'kda' => 1.06, 'adr' => 92, 'hs' => '17%', 'fk' => 0, 'fd' => 3, 'kast' => '60%', 'rating' => 0.80]
                ],
                'enemy' => [
                    ['player' => 'Riot', 'k' => 23, 'd' => 15, 'a' => 4, 'diff' => 8, 'kda' => 1.80, 'adr' => 165, 'hs' => '31%', 'fk' => 6, 'fd' => 2, 'kast' => '77%', 'rating' => 1.34],
                    ['player' => 'Blitz', 'k' => 19, 'd' => 14, 'a' => 7, 'diff' => 5, 'kda' => 1.86, 'adr' => 145, 'hs' => '29%', 'fk' => 3, 'fd' => 2, 'kast' => '74%', 'rating' => 1.25],
                    ['player' => 'Nova', 'k' => 15, 'd' => 12, 'a' => 8, 'diff' => 3, 'kda' => 1.91, 'adr' => 126, 'hs' => '24%', 'fk' => 1, 'fd' => 2, 'kast' => '72%', 'rating' => 1.12],
                    ['player' => 'Echo', 'k' => 12, 'd' => 13, 'a' => 11, 'diff' => -1, 'kda' => 1.77, 'adr' => 110, 'hs' => '19%', 'fk' => 1, 'fd' => 3, 'kast' => '70%', 'rating' => 1.03],
                    ['player' => 'Shade', 'k' => 10, 'd' => 10, 'a' => 12, 'diff' => 0, 'kda' => 2.20, 'adr' => 98, 'hs' => '16%', 'fk' => 0, 'fd' => 1, 'kast' => '75%', 'rating' => 0.99]
                ],
                'rounds' => ['L','W','L','W','L','W','L','W','L','L','W','L','W','L','W','W','L','W','L','L','W','L','L']
            ],
            [
                'id' => 'map3',
                'name' => 'Lotus',
                'score' => '13:8',
                'result' => 'W',
                'nexus' => [
                    ['player' => 'Apex', 'slug' => 'apex', 'k' => 22, 'd' => 13, 'a' => 6, 'diff' => 9, 'kda' => 2.15, 'adr' => 160, 'hs' => '30%', 'fk' => 5, 'fd' => 1, 'kast' => '82%', 'rating' => 1.36],
                    ['player' => 'Chronos', 'slug' => 'chronos', 'k' => 15, 'd' => 12, 'a' => 13, 'diff' => 3, 'kda' => 2.33, 'adr' => 124, 'hs' => '22%', 'fk' => 1, 'fd' => 2, 'kast' => '84%', 'rating' => 1.19],
                    ['player' => 'Nyx', 'slug' => 'nyx', 'k' => 16, 'd' => 14, 'a' => 7, 'diff' => 2, 'kda' => 1.64, 'adr' => 132, 'hs' => '24%', 'fk' => 2, 'fd' => 3, 'kast' => '78%', 'rating' => 1.11],
                    ['player' => 'Zephyr', 'slug' => 'zephyr', 'k' => 12, 'd' => 11, 'a' => 10, 'diff' => 1, 'kda' => 2.00, 'adr' => 109, 'hs' => '20%', 'fk' => 0, 'fd' => 2, 'kast' => '80%', 'rating' => 1.01],
                    ['player' => 'Ion', 'slug' => 'ion', 'k' => 11, 'd' => 12, 'a' => 11, 'diff' => -1, 'kda' => 1.83, 'adr' => 101, 'hs' => '18%', 'fk' => 1, 'fd' => 2, 'kast' => '76%', 'rating' => 0.97]
                ],
                'enemy' => [
                    ['player' => 'Riot', 'k' => 17, 'd' => 16, 'a' => 4, 'diff' => 1, 'kda' => 1.31, 'adr' => 133, 'hs' => '26%', 'fk' => 2, 'fd' => 3, 'kast' => '67%', 'rating' => 1.02],
                    ['player' => 'Blitz', 'k' => 14, 'd' => 15, 'a' => 6, 'diff' => -1, 'kda' => 1.33, 'adr' => 121, 'hs' => '22%', 'fk' => 1, 'fd' => 3, 'kast' => '64%', 'rating' => 0.95],
                    ['player' => 'Nova', 'k' => 12, 'd' => 13, 'a' => 8, 'diff' => -1, 'kda' => 1.54, 'adr' => 112, 'hs' => '19%', 'fk' => 0, 'fd' => 2, 'kast' => '66%', 'rating' => 0.90],
                    ['player' => 'Echo', 'k' => 10, 'd' => 16, 'a' => 9, 'diff' => -6, 'kda' => 1.19, 'adr' => 95, 'hs' => '17%', 'fk' => 0, 'fd' => 4, 'kast' => '61%', 'rating' => 0.83],
                    ['player' => 'Shade', 'k' => 8, 'd' => 16, 'a' => 10, 'diff' => -8, 'kda' => 1.12, 'adr' => 88, 'hs' => '15%', 'fk' => 0, 'fd' => 2, 'kast' => '58%', 'rating' => 0.76]
                ],
                'rounds' => ['W','W','L','W','W','L','W','W','L','W','W','L','W','W','L','W','W','L','W','W','W']
            ]
        ],
        'team_stats' => [
            ['label' => 'Total Kills', 'left' => 314, 'right' => 286],
            ['label' => 'Avg KDA', 'left' => 1.84, 'right' => 1.41],
            ['label' => 'Total Damage', 'left' => 4832, 'right' => 4410],
            ['label' => 'First Bloods', 'left' => 21, 'right' => 13],
            ['label' => 'Clutches', 'left' => 8, 'right' => 3]
        ]
    ]
];

if (!isset($matches[$match_id])) {
    $match_id = 'nexus-vs-fenix-2026-05-25';
}

$match = $matches[$match_id];
$custom_page_title = $match['title'];

require_once 'includes/header.php';
?>

<section class="match-detail-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a>
            <span class="separator">&gt;</span>
            <a href="matches.php">Matches</a>
            <span class="separator">&gt;</span>
            <span class="current"><?php echo htmlspecialchars($match['title'], ENT_QUOTES, 'UTF-8'); ?></span>
        </nav>

        <div class="flex-between" style="flex-wrap: wrap; gap: 14px; margin-bottom: 1rem;">
            <p class="match-detail-meta-text" style="margin: 0;"><?php echo htmlspecialchars($match['league'], ENT_QUOTES, 'UTF-8'); ?> | <?php echo htmlspecialchars($match['stage'], ENT_QUOTES, 'UTF-8'); ?></p>
            <span class="bo-indicator"><?php echo htmlspecialchars($match['bo'], ENT_QUOTES, 'UTF-8'); ?></span>
        </div>

        <div class="match-detail-versus-wrapper">
            <div class="match-team">
                <div class="match-team-logo nexus">
                    <svg width="90" height="90" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 22H7L12 12L17 22H22L12 2Z" fill="#00f0ff"/></svg>
                </div>
                <div class="match-team-name">NEXUS</div>
            </div>
            <div class="match-detail-score-box">
                <div class="match-detail-score <?php echo $match['nexus_won'] ? 'win' : 'loss'; ?>"><?php echo htmlspecialchars($match['score'], ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="match-detail-meta-text"><?php echo htmlspecialchars($match['date'], ENT_QUOTES, 'UTF-8'); ?></div>
                <div style="display:flex; justify-content:center; gap:8px; margin-top:12px;">
                    <?php foreach ($match['maps'] as $dot): ?>
                        <span class="legend-dot <?php echo $dot['result'] === 'W' ? 'win' : 'loss'; ?>" style="width: 12px; height: 12px; border-radius: 50%;"></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="match-team">
                <div class="match-team-logo">
                    <svg width="90" height="90" viewBox="0 0 24 24" fill="none"><path d="M12 2L22 8L22 16L12 22L2 16L2 8L12 2Z" fill="#ff3b5c"/></svg>
                </div>
                <div class="match-team-name">Fenix Gaming</div>
            </div>
        </div>
    </div>
</section>

<section class="py-section">
    <div class="container">
        <div class="map-tabs-container animate-on-scroll">
            <div class="tab-nav map-tabs">
                <?php foreach ($match['maps'] as $index => $map): ?>
                    <button class="tab-btn map-tab <?php echo $index === 0 ? 'active' : ''; ?>" data-map-id="<?php echo htmlspecialchars($map['id'], ENT_QUOTES, 'UTF-8'); ?>">
                        <span class="map-tab-name"><?php echo htmlspecialchars($map['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="map-tab-score"><?php echo htmlspecialchars($map['score'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <?php foreach ($match['maps'] as $index => $map): ?>
            <article id="map-scoreboard-<?php echo htmlspecialchars($map['id'], ENT_QUOTES, 'UTF-8'); ?>" class="scoreboard-map-content <?php echo $index === 0 ? 'active' : ''; ?> animate-on-scroll">
                <div class="scoreboard-team-block">
                    <div class="scoreboard-team-header nexus-header">NEXUS - <?php echo htmlspecialchars($map['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="data-table-container scoreboard-table">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Spieler</th>
                                    <th class="sortable-header" data-sort-type="numeric">K</th>
                                    <th class="sortable-header" data-sort-type="numeric">D</th>
                                    <th class="sortable-header" data-sort-type="numeric">A</th>
                                    <th class="sortable-header" data-sort-type="numeric">+/-</th>
                                    <th class="sortable-header" data-sort-type="numeric">KDA</th>
                                    <th class="sortable-header" data-sort-type="numeric">ADR</th>
                                    <th class="sortable-header" data-sort-type="numeric">HS%</th>
                                    <th class="sortable-header" data-sort-type="numeric">FK</th>
                                    <th class="sortable-header" data-sort-type="numeric">FD</th>
                                    <th class="sortable-header" data-sort-type="numeric">KAST%</th>
                                    <th class="sortable-header" data-sort-type="numeric">Rating</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($map['nexus'] as $player): ?>
                                    <tr>
                                        <td class="team-cell">
                                            <a href="player-detail.php?player=<?php echo urlencode($player['slug']); ?>"><?php echo htmlspecialchars($player['player'], ENT_QUOTES, 'UTF-8'); ?></a>
                                            <?php if (!empty($player['mvp'])): ?><span class="mvp-badge">MVP</span><?php endif; ?>
                                        </td>
                                        <td><?php echo (int)$player['k']; ?></td>
                                        <td><?php echo (int)$player['d']; ?></td>
                                        <td><?php echo (int)$player['a']; ?></td>
                                        <td style="color: <?php echo $player['diff'] >= 0 ? 'var(--success)' : 'var(--danger)'; ?>;"><?php echo $player['diff'] >= 0 ? '+' : ''; ?><?php echo (int)$player['diff']; ?></td>
                                        <td><?php echo number_format((float)$player['kda'], 2, '.', ''); ?></td>
                                        <td><?php echo (int)$player['adr']; ?></td>
                                        <td><?php echo htmlspecialchars($player['hs'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo (int)$player['fk']; ?></td>
                                        <td><?php echo (int)$player['fd']; ?></td>
                                        <td><?php echo htmlspecialchars($player['kast'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo number_format((float)$player['rating'], 2, '.', ''); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="scoreboard-team-block">
                    <div class="scoreboard-team-header enemy-header">FENIX</div>
                    <div class="data-table-container scoreboard-table">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Spieler</th>
                                    <th>K</th><th>D</th><th>A</th><th>+/-</th><th>KDA</th><th>ADR</th><th>HS%</th><th>FK</th><th>FD</th><th>KAST%</th><th>Rating</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($map['enemy'] as $player): ?>
                                    <tr>
                                        <td class="team-cell"><?php echo htmlspecialchars($player['player'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo (int)$player['k']; ?></td>
                                        <td><?php echo (int)$player['d']; ?></td>
                                        <td><?php echo (int)$player['a']; ?></td>
                                        <td style="color: <?php echo $player['diff'] >= 0 ? 'var(--success)' : 'var(--danger)'; ?>;"><?php echo $player['diff'] >= 0 ? '+' : ''; ?><?php echo (int)$player['diff']; ?></td>
                                        <td><?php echo number_format((float)$player['kda'], 2, '.', ''); ?></td>
                                        <td><?php echo (int)$player['adr']; ?></td>
                                        <td><?php echo htmlspecialchars($player['hs'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo (int)$player['fk']; ?></td>
                                        <td><?php echo (int)$player['fd']; ?></td>
                                        <td><?php echo htmlspecialchars($player['kast'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo number_format((float)$player['rating'], 2, '.', ''); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <section class="round-timeline-container">
                    <h3>Runden-Verlauf</h3>
                    <div class="round-timeline">
                        <?php foreach ($map['rounds'] as $roundIndex => $round): ?>
                            <div class="round-slot <?php echo $round === 'W' ? 'win' : 'loss'; ?>" data-tooltip="Runde <?php echo $roundIndex + 1; ?> | <?php echo $round === 'W' ? 'Gewonnen' : 'Verloren'; ?> | Seite: <?php echo $roundIndex < 12 ? 'Attack' : 'Defense'; ?>">
                                <?php echo $round === 'W' ? '✓' : '✗'; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="round-timeline-legend">
                        <span class="legend-item"><span class="legend-dot win"></span> Win</span>
                        <span class="legend-item"><span class="legend-dot loss"></span> Loss</span>
                    </div>
                </section>
            </article>
        <?php endforeach; ?>

        <section class="animate-on-scroll">
            <h2 class="section-title">Team-Gesamtstatistiken</h2>
            <div class="team-stats-comparison-grid">
                <?php foreach ($match['team_stats'] as $stat): ?>
                    <?php
                    $left = (float)$stat['left'];
                    $right = (float)$stat['right'];
                    $sum = max(1, $left + $right);
                    $leftWidth = round(($left / $sum) * 100, 1);
                    $rightWidth = 100 - $leftWidth;
                    ?>
                    <div class="stat-comparison-bar">
                        <div class="stat-bar-labels">
                            <span class="stat-bar-val-left"><?php echo htmlspecialchars((string)$stat['left'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="stat-bar-title"><?php echo htmlspecialchars($stat['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="stat-bar-val-right"><?php echo htmlspecialchars((string)$stat['right'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <div class="stat-bar-track">
                            <div class="stat-bar-fill-left" data-width="<?php echo $leftWidth; ?>%"></div>
                            <div class="stat-bar-fill-right" data-width="<?php echo $rightWidth; ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
