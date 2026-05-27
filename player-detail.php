<?php
$requested_player = strtolower((string)($_GET['player'] ?? 'apex'));
$player_slug = preg_replace('/[^a-z0-9-]/', '', $requested_player);

$players = [
    'apex' => [
        'ign' => 'Apex',
        'real_name' => 'Leon Kraemer',
        'nationality' => 'DE',
        'role' => 'IGL / Duelist',
        'team_slug' => 'valorant',
        'team_name' => 'NEXUS Valorant',
        'age' => 23,
        'birthdate' => '2003-02-18',
        'joined' => '2024-01-12',
        'social' => [
            'x' => 'https://x.com/nexus_apex',
            'twitch' => 'https://twitch.tv/nexus_apex',
            'youtube' => 'https://youtube.com/@nexus_apex',
            'instagram' => 'https://instagram.com/nexus_apex'
        ],
        'stats' => [
            ['label' => 'Rating', 'value' => '1.27', 'highlight' => true],
            ['label' => 'KDA', 'value' => '1.42'],
            ['label' => 'Win Rate', 'value' => '71%'],
            ['label' => 'Maps', 'value' => '156'],
            ['label' => 'ACS', 'value' => '295'],
            ['label' => 'KAST', 'value' => '74%'],
            ['label' => 'First Kills', 'value' => '148'],
            ['label' => 'Headshot %', 'value' => '27%']
        ],
        'performance' => [71, 69, 74, 76, 70, 79, 81, 78, 83, 85],
        'performance_result' => ['W', 'L', 'W', 'W', 'L', 'W', 'W', 'W', 'W', 'W'],
        'signature' => [
            ['name' => 'Jett', 'winrate' => 73, 'share' => 44],
            ['name' => 'Raze', 'winrate' => 69, 'share' => 31],
            ['name' => 'Yoru', 'winrate' => 64, 'share' => 25]
        ],
        'matches' => [
            ['id' => 'nexus-vs-fenix-2026-05-25', 'date' => '25.05.2026', 'opponent' => 'Fenix Gaming', 'map' => 'Ascent', 'score' => '13:9', 'kda' => '24/14/5'],
            ['id' => 'nexus-vs-vertex-2026-05-21', 'date' => '21.05.2026', 'opponent' => 'Vertex', 'map' => 'Bind', 'score' => '13:7', 'kda' => '21/13/6'],
            ['id' => 'nexus-vs-giants-2026-05-19', 'date' => '19.05.2026', 'opponent' => 'Giants', 'map' => 'Lotus', 'score' => '10:13', 'kda' => '18/17/7'],
            ['id' => 'nexus-vs-zen-2026-05-15', 'date' => '15.05.2026', 'opponent' => 'ZEN', 'map' => 'Haven', 'score' => '13:11', 'kda' => '23/15/8'],
            ['id' => 'nexus-vs-breach-2026-05-11', 'date' => '11.05.2026', 'opponent' => 'Breach', 'map' => 'Icebox', 'score' => '13:6', 'kda' => '20/11/4'],
            ['id' => 'nexus-vs-prime-2026-05-07', 'date' => '07.05.2026', 'opponent' => 'Prime', 'map' => 'Sunset', 'score' => '13:8', 'kda' => '19/13/5'],
            ['id' => 'nexus-vs-echo-2026-05-05', 'date' => '05.05.2026', 'opponent' => 'Echo', 'map' => 'Ascent', 'score' => '13:10', 'kda' => '22/14/6'],
            ['id' => 'nexus-vs-pulse-2026-05-03', 'date' => '03.05.2026', 'opponent' => 'Pulse', 'map' => 'Split', 'score' => '13:5', 'kda' => '25/12/3'],
            ['id' => 'nexus-vs-raven-2026-04-30', 'date' => '30.04.2026', 'opponent' => 'Raven', 'map' => 'Bind', 'score' => '13:9', 'kda' => '20/15/8'],
            ['id' => 'nexus-vs-core-2026-04-27', 'date' => '27.04.2026', 'opponent' => 'Core', 'map' => 'Lotus', 'score' => '13:11', 'kda' => '21/16/7']
        ],
        'awards' => ['VCT Stage MVP x2', 'Clutch of the Split', 'Duelist of the Month']
    ],
    'chronos' => [
        'ign' => 'Chronos',
        'real_name' => 'Mika Lenz',
        'nationality' => 'AT',
        'role' => 'Initiator',
        'team_slug' => 'valorant',
        'team_name' => 'NEXUS Valorant',
        'age' => 21,
        'birthdate' => '2005-01-03',
        'joined' => '2024-03-22',
        'social' => [
            'x' => 'https://x.com/nexus_chronos',
            'twitch' => 'https://twitch.tv/nexus_chronos',
            'youtube' => 'https://youtube.com/@nexus_chronos',
            'instagram' => 'https://instagram.com/nexus_chronos'
        ],
        'stats' => [
            ['label' => 'Rating', 'value' => '1.18', 'highlight' => true],
            ['label' => 'KDA', 'value' => '1.21'],
            ['label' => 'Win Rate', 'value' => '67%'],
            ['label' => 'Maps', 'value' => '138'],
            ['label' => 'ACS', 'value' => '220'],
            ['label' => 'KAST', 'value' => '82%'],
            ['label' => 'Assists', 'value' => '312'],
            ['label' => 'Headshot %', 'value' => '24%']
        ],
        'performance' => [64, 67, 68, 71, 70, 73, 72, 74, 76, 77],
        'performance_result' => ['L', 'W', 'W', 'W', 'L', 'W', 'W', 'W', 'W', 'W'],
        'signature' => [
            ['name' => 'Sova', 'winrate' => 70, 'share' => 41],
            ['name' => 'Fade', 'winrate' => 65, 'share' => 36],
            ['name' => 'Skye', 'winrate' => 60, 'share' => 23]
        ],
        'matches' => [
            ['id' => 'nexus-vs-fenix-2026-05-25', 'date' => '25.05.2026', 'opponent' => 'Fenix Gaming', 'map' => 'Ascent', 'score' => '13:9', 'kda' => '16/12/14'],
            ['id' => 'nexus-vs-vertex-2026-05-21', 'date' => '21.05.2026', 'opponent' => 'Vertex', 'map' => 'Bind', 'score' => '13:7', 'kda' => '15/11/13']
        ],
        'awards' => ['Utility Master Award', 'Best Support Fragger']
    ],
    'viper' => [
        'ign' => 'Viper',
        'real_name' => 'Daniel Roth',
        'nationality' => 'DE',
        'role' => 'AWPer',
        'team_slug' => 'cs2',
        'team_name' => 'NEXUS CS2',
        'age' => 24,
        'birthdate' => '2002-09-14',
        'joined' => '2025-11-04',
        'social' => [
            'x' => 'https://x.com/nexus_viper',
            'twitch' => 'https://twitch.tv/nexus_viper',
            'youtube' => 'https://youtube.com/@nexus_viper',
            'instagram' => 'https://instagram.com/nexus_viper'
        ],
        'stats' => [
            ['label' => 'Rating 2.0', 'value' => '1.35', 'highlight' => true],
            ['label' => 'K/D', 'value' => '1.31'],
            ['label' => 'Win Rate', 'value' => '63%'],
            ['label' => 'Maps', 'value' => '119'],
            ['label' => 'ADR', 'value' => '87.5'],
            ['label' => 'HS%', 'value' => '52%'],
            ['label' => 'Clutches', 'value' => '26'],
            ['label' => 'First Kills', 'value' => '101']
        ],
        'performance' => [62, 65, 66, 64, 69, 71, 68, 73, 75, 77],
        'performance_result' => ['L', 'W', 'W', 'L', 'W', 'W', 'L', 'W', 'W', 'W'],
        'signature' => [
            ['name' => 'AWP', 'winrate' => 68, 'share' => 49],
            ['name' => 'AK-47', 'winrate' => 64, 'share' => 33],
            ['name' => 'Deagle', 'winrate' => 57, 'share' => 18]
        ],
        'matches' => [
            ['id' => 'nexus-vs-big-2026-05-18', 'date' => '18.05.2026', 'opponent' => 'BIG Clan', 'map' => 'Inferno', 'score' => '11:13', 'kda' => '22/16/3'],
            ['id' => 'nexus-vs-attax-2026-05-12', 'date' => '12.05.2026', 'opponent' => 'aTTaX', 'map' => 'Nuke', 'score' => '16:11', 'kda' => '24/15/5']
        ],
        'awards' => ['AWPer of the Week', 'Highest ADR Matchday 4']
    ]
];

if (!isset($players[$player_slug])) {
    $player_slug = 'apex';
}

$player = $players[$player_slug];
$custom_page_title = $player['ign'];

require_once 'includes/header.php';
?>

<section class="player-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a>
            <span class="separator">&gt;</span>
            <a href="team.php">Teams</a>
            <span class="separator">&gt;</span>
            <a href="team-detail.php?team=<?php echo urlencode($player['team_slug']); ?>"><?php echo htmlspecialchars($player['team_name'], ENT_QUOTES, 'UTF-8'); ?></a>
            <span class="separator">&gt;</span>
            <span class="current"><?php echo htmlspecialchars($player['ign'], ENT_QUOTES, 'UTF-8'); ?></span>
        </nav>

        <div class="player-hero-grid">
            <div class="player-portrait-container">
                <svg class="player-portrait-svg" viewBox="0 0 300 420" xmlns="http://www.w3.org/2000/svg">
                    <rect width="300" height="420" fill="#0a0a0f"/>
                    <circle cx="150" cy="135" r="68" fill="#12121a" stroke="#00f0ff" stroke-width="2"/>
                    <path d="M70 340 C 70 250, 230 250, 230 340" fill="#12121a" stroke="#00f0ff" stroke-width="2"/>
                    <text x="150" y="390" text-anchor="middle" fill="#8888a0" font-family="Orbitron" font-size="18"><?php echo htmlspecialchars($player['ign'], ENT_QUOTES, 'UTF-8'); ?></text>
                </svg>
            </div>
            <div class="player-info-panel">
                <h1 class="player-ign-glitch glitch-text" data-text="<?php echo htmlspecialchars($player['ign'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($player['ign'], ENT_QUOTES, 'UTF-8'); ?></h1>
                <div class="player-real-name">
                    <?php echo htmlspecialchars($player['real_name'], ENT_QUOTES, 'UTF-8'); ?>
                    <span class="tag"><?php echo htmlspecialchars($player['nationality'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <div class="player-meta-badges">
                    <div class="player-meta-badge">Rolle <span><?php echo htmlspecialchars($player['role'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                    <div class="player-meta-badge">Team <span><a href="team-detail.php?team=<?php echo urlencode($player['team_slug']); ?>"><?php echo htmlspecialchars($player['team_name'], ENT_QUOTES, 'UTF-8'); ?></a></span></div>
                    <div class="player-meta-badge">Alter <span><?php echo (int)$player['age']; ?></span></div>
                    <div class="player-meta-badge">Geboren <span><?php echo htmlspecialchars($player['birthdate'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                    <div class="player-meta-badge">Seit <span><?php echo htmlspecialchars($player['joined'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                </div>
                <div class="player-social-list social-icons">
                    <?php foreach ($player['social'] as $name => $url): ?>
                        <a href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
                            <span style="font-size: 0.68rem; text-transform: uppercase;"><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-section">
    <div class="container">
        <div class="text-center mb-8 animate-on-scroll"><h2 class="section-title">Karriere-Statistiken</h2></div>
        <div class="player-stat-dashboard animate-on-scroll">
            <?php foreach ($player['stats'] as $stat): ?>
                <article class="player-stat-card">
                    <div class="player-stat-val <?php echo !empty($stat['highlight']) ? 'highlight' : ''; ?>"><?php echo htmlspecialchars($stat['value'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="player-stat-label"><?php echo htmlspecialchars($stat['label'], ENT_QUOTES, 'UTF-8'); ?></div>
                </article>
            <?php endforeach; ?>
        </div>

        <section class="performance-chart animate-on-scroll">
            <h2 class="section-title">Performance-Verlauf</h2>
            <div class="performance-chart-wrapper">
                <?php foreach ($player['performance'] as $index => $value): ?>
                    <?php
                    $result = $player['performance_result'][$index] ?? 'W';
                    $height = max(12, (int)($value * 2));
                    ?>
                    <div class="chart-bar-wrap">
                        <div class="chart-bar <?php echo $result === 'W' ? 'win-match' : 'loss-match'; ?>" style="height: <?php echo $height; ?>px;">
                            <span class="chart-val-popup"><?php echo (int)$value; ?></span>
                        </div>
                        <div class="chart-label">M<?php echo $index + 1; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="animate-on-scroll">
            <h2 class="section-title">Signature Picks</h2>
            <div class="signature-agents-grid">
                <?php foreach ($player['signature'] as $signature): ?>
                    <article class="agent-bar">
                        <div class="agent-icon-circle"></div>
                        <div class="agent-info">
                            <div class="agent-name-row">
                                <span class="agent-name"><?php echo htmlspecialchars($signature['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="agent-winrate"><?php echo (int)$signature['winrate']; ?>% WR</span>
                            </div>
                            <div class="agent-progress-track">
                                <div class="agent-progress-fill" data-width="<?php echo (int)$signature['share']; ?>%" style="width: <?php echo (int)$signature['share']; ?>%;"></div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="match-history-table animate-on-scroll">
            <h2 class="section-title">Letzte Matches</h2>
            <div class="data-table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Datum</th>
                            <th>Gegner</th>
                            <th>Map</th>
                            <th>Score</th>
                            <th>K/D/A</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($player['matches'] as $match): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($match['date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($match['opponent'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($match['map'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($match['score'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($match['kda'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><a href="match-detail.php?match=<?php echo urlencode($match['id']); ?>">Ansehen</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="animate-on-scroll">
            <h2 class="section-title">Awards</h2>
            <div class="achievement-grid">
                <?php foreach ($player['awards'] as $award): ?>
                    <article class="achievement-badge"><?php echo htmlspecialchars($award, ENT_QUOTES, 'UTF-8'); ?></article>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
