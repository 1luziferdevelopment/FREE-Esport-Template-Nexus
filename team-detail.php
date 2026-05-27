<?php
$requested_team = strtolower((string)($_GET['team'] ?? 'valorant'));
$team_slug = preg_replace('/[^a-z0-9-]/', '', $requested_team);

$teams = [
    'valorant' => [
        'name' => 'NEXUS Valorant',
        'game' => 'VALORANT',
        'founded' => 'Gegruendet: Februar 2024',
        'description' => 'Das Valorant-Team von NEXUS ist bekannt fuer kontrollierten Mid-Round-Call und hohe Utility-Effizienz. Nach einem intensiven Rebuild spielt der Core seit drei Splits zusammen und gehoert konstant zu den Top-Teams in EMEA.',
        'record' => ['wins' => 14, 'losses' => 4],
        'form' => ['W', 'W', 'L', 'W', 'W'],
        'ranking' => '#2 in VCT EMEA',
        'players' => [
            ['slug' => 'apex', 'ign' => 'Apex', 'role' => 'IGL / Duelist', 'nation' => 'DE', 'stats' => 'ACS 295 | KAST 74%'],
            ['slug' => 'chronos', 'ign' => 'Chronos', 'role' => 'Initiator', 'nation' => 'AT', 'stats' => 'ACS 220 | KAST 82%'],
            ['slug' => 'nyx', 'ign' => 'Nyx', 'role' => 'Controller', 'nation' => 'SE', 'stats' => 'ACS 204 | KAST 80%'],
            ['slug' => 'zephyr', 'ign' => 'Zephyr', 'role' => 'Sentinel', 'nation' => 'PL', 'stats' => 'ACS 198 | KAST 78%'],
            ['slug' => 'ion', 'ign' => 'Ion', 'role' => 'Flex', 'nation' => 'DK', 'stats' => 'ACS 212 | KAST 76%']
        ],
        'staff' => [
            ['name' => 'Viktor Zeus Romanov', 'role' => 'Head Coach'],
            ['name' => 'Lea Cipher Martens', 'role' => 'Analyst'],
            ['name' => 'Sarah Nova Vance', 'role' => 'Team Manager']
        ],
        'achievements' => [
            ['year' => '2026', 'title' => 'VCT EMEA Stage 2 - Runner-up', 'desc' => 'Finale nach 3:1 Halbfinal-Sieg erreicht.'],
            ['year' => '2025', 'title' => 'DACH Masters Champion', 'desc' => 'Perfect Lower Bracket Run ohne Mapverlust.'],
            ['year' => '2024', 'title' => 'NLC Invitational Winner', 'desc' => 'Erster Titel der Team-Historie.']
        ],
        'recent_matches' => [
            ['id' => 'nexus-vs-fenix-2026-05-25', 'result' => 'W', 'score' => '3:1', 'opponent' => 'Fenix Gaming', 'event' => 'VCT EMEA'],
            ['id' => 'nexus-vs-vertex-2026-05-21', 'result' => 'W', 'score' => '2:0', 'opponent' => 'Vertex', 'event' => 'VCT EMEA'],
            ['id' => 'nexus-vs-giants-2026-05-19', 'result' => 'L', 'score' => '1:2', 'opponent' => 'Giants', 'event' => 'VCT EMEA'],
            ['id' => 'nexus-vs-zen-2026-05-15', 'result' => 'W', 'score' => '2:1', 'opponent' => 'ZEN', 'event' => 'VCT EMEA'],
            ['id' => 'nexus-vs-breach-2026-05-11', 'result' => 'W', 'score' => '2:0', 'opponent' => 'Breach', 'event' => 'VCT EMEA']
        ]
    ],
    'lol' => [
        'name' => 'NEXUS League of Legends',
        'game' => 'League of Legends',
        'founded' => 'Gegruendet: August 2023',
        'description' => 'Das LoL-Roster kombiniert Macro-Disziplin mit aggressivem Objective-Setup. Das Team ist fuer starke Mid-Game-Transitions bekannt und spielt konstant um Top-Platzierungen in der Prime League.',
        'record' => ['wins' => 12, 'losses' => 5],
        'form' => ['W', 'L', 'W', 'W', 'L'],
        'ranking' => '#3 in Prime League Div 1',
        'players' => [
            ['slug' => 'zenith', 'ign' => 'Zenith', 'role' => 'Mid', 'nation' => 'DE', 'stats' => 'KDA 5.8 | KP 68%'],
            ['slug' => 'kaiser', 'ign' => 'Kaiser', 'role' => 'Jungle', 'nation' => 'CH', 'stats' => 'KDA 4.2 | Obj 72%'],
            ['slug' => 'aurora', 'ign' => 'Aurora', 'role' => 'ADC', 'nation' => 'FR', 'stats' => 'KDA 4.9 | DPM 691'],
            ['slug' => 'warden', 'ign' => 'Warden', 'role' => 'Top', 'nation' => 'BE', 'stats' => 'KDA 3.7 | GD15 +324'],
            ['slug' => 'pulse', 'ign' => 'Pulse', 'role' => 'Support', 'nation' => 'NL', 'stats' => 'KDA 4.6 | Vision 2.1']
        ],
        'staff' => [
            ['name' => 'Markus CoachM Becker', 'role' => 'Head Coach'],
            ['name' => 'Ilona Grid Weiss', 'role' => 'Strategic Analyst'],
            ['name' => 'Mira Echo Hein', 'role' => 'Team Manager']
        ],
        'achievements' => [
            ['year' => '2026', 'title' => 'Prime League Playoffs - Top 4', 'desc' => 'Semifinale nach 2:1 gegen SK Prime.'],
            ['year' => '2025', 'title' => 'Prime League Div 1 - 2. Platz', 'desc' => 'Stabile Saison mit 70% Match-Winrate.'],
            ['year' => '2024', 'title' => 'Rising Stars Cup Gewinner', 'desc' => 'Undefeated Run im Offseason-Cup.']
        ],
        'recent_matches' => [
            ['id' => 'nexus-vs-uol-2026-05-22', 'result' => 'W', 'score' => '2:0', 'opponent' => 'Unicorns', 'event' => 'Prime League'],
            ['id' => 'nexus-vs-sk-2026-05-18', 'result' => 'L', 'score' => '1:2', 'opponent' => 'SK Prime', 'event' => 'Prime League'],
            ['id' => 'nexus-vs-mouz-2026-05-15', 'result' => 'W', 'score' => '2:1', 'opponent' => 'MOUZ NXT', 'event' => 'Prime League'],
            ['id' => 'nexus-vs-big-2026-05-12', 'result' => 'W', 'score' => '2:0', 'opponent' => 'BIG', 'event' => 'Prime League'],
            ['id' => 'nexus-vs-eins-2026-05-09', 'result' => 'L', 'score' => '0:2', 'opponent' => 'Eintracht', 'event' => 'Prime League']
        ]
    ],
    'cs2' => [
        'name' => 'NEXUS CS2',
        'game' => 'Counter-Strike 2',
        'founded' => 'Gegruendet: November 2022',
        'description' => 'Das CS2-Team setzt auf strukturiertes Utility-Game und schnelle Mid-Round-Reads. Vor allem auf Inferno und Mirage zeigt das Line-up konstant hohe Clutch-Quoten.',
        'record' => ['wins' => 10, 'losses' => 7],
        'form' => ['L', 'W', 'W', 'L', 'W'],
        'ranking' => '#5 in ESL Meisterschaft',
        'players' => [
            ['slug' => 'viper', 'ign' => 'Viper', 'role' => 'AWPer', 'nation' => 'DE', 'stats' => 'Rating 1.35 | ADR 87.5'],
            ['slug' => 'specter', 'ign' => 'Specter', 'role' => 'Rifler', 'nation' => 'PL', 'stats' => 'Rating 1.18 | HS 58%'],
            ['slug' => 'forge', 'ign' => 'Forge', 'role' => 'IGL', 'nation' => 'CZ', 'stats' => 'Rating 1.02 | KAST 72%'],
            ['slug' => 'rune', 'ign' => 'Rune', 'role' => 'Entry', 'nation' => 'NO', 'stats' => 'Rating 1.11 | Entry 54%'],
            ['slug' => 'halo', 'ign' => 'Halo', 'role' => 'Support', 'nation' => 'DK', 'stats' => 'Rating 1.06 | KAST 75%']
        ],
        'staff' => [
            ['name' => 'Tobias Rook Lindner', 'role' => 'Head Coach'],
            ['name' => 'Marius Frame Novak', 'role' => 'Analyst'],
            ['name' => 'Clara Wave Engel', 'role' => 'Team Manager']
        ],
        'achievements' => [
            ['year' => '2026', 'title' => 'ESL Meisterschaft - Top 6', 'desc' => 'Starke Group Stage mit 4:1 Start.'],
            ['year' => '2025', 'title' => 'DACH CS Masters Champion', 'desc' => 'Finale mit 16:11 auf Nuke entschieden.'],
            ['year' => '2024', 'title' => 'Open Cup Series Sieger', 'desc' => 'Neues Roster gewinnt erstes Event.']
        ],
        'recent_matches' => [
            ['id' => 'nexus-vs-big-2026-05-18', 'result' => 'L', 'score' => '1:2', 'opponent' => 'BIG Clan', 'event' => 'ESL Meisterschaft'],
            ['id' => 'nexus-vs-attax-2026-05-12', 'result' => 'W', 'score' => '2:0', 'opponent' => 'aTTaX', 'event' => 'ESL Meisterschaft'],
            ['id' => 'nexus-vs-mouz-2026-05-10', 'result' => 'W', 'score' => '2:1', 'opponent' => 'MOUZ NXT', 'event' => 'ESL Meisterschaft'],
            ['id' => 'nexus-vs-sprout-2026-05-07', 'result' => 'L', 'score' => '0:2', 'opponent' => 'Sprout', 'event' => 'ESL Meisterschaft'],
            ['id' => 'nexus-vs-fsn-2026-05-03', 'result' => 'W', 'score' => '2:1', 'opponent' => 'FSN', 'event' => 'ESL Meisterschaft']
        ]
    ]
];

if (!isset($teams[$team_slug])) {
    $team_slug = 'valorant';
}

$team = $teams[$team_slug];
$custom_page_title = $team['name'];

require_once 'includes/header.php';
?>

<section class="team-detail-banner">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a>
            <span class="separator">&gt;</span>
            <a href="team.php">Teams</a>
            <span class="separator">&gt;</span>
            <span class="current"><?php echo htmlspecialchars($team['name'], ENT_QUOTES, 'UTF-8'); ?></span>
        </nav>

        <div class="team-logo-banner-wrap">
            <svg width="72" height="72" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L2 22H7L12 12L17 22H22L12 2Z" fill="#00f0ff"/>
            </svg>
        </div>
        <h1 class="team-banner-title"><?php echo htmlspecialchars($team['name'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="team-banner-subtitle"><?php echo htmlspecialchars($team['game'], ENT_QUOTES, 'UTF-8'); ?> | <?php echo htmlspecialchars($team['founded'], ENT_QUOTES, 'UTF-8'); ?></p>
    </div>
</section>

<section class="py-section">
    <div class="container">
        <div class="team-info-grid animate-on-scroll">
            <article class="team-about-box">
                <h2 class="section-title">Team Info</h2>
                <p class="team-about-text"><?php echo htmlspecialchars($team['description'], ENT_QUOTES, 'UTF-8'); ?></p>
            </article>

            <aside class="team-stats-box">
                <div class="team-record-card">
                    <div class="record-title">Saison Bilanz</div>
                    <div class="team-record-display">
                        <div>
                            <div class="record-val" style="color: var(--success);"><?php echo (int)$team['record']['wins']; ?></div>
                            <div class="record-title">Wins</div>
                        </div>
                        <div>
                            <div class="record-val" style="color: var(--danger);"><?php echo (int)$team['record']['losses']; ?></div>
                            <div class="record-title">Losses</div>
                        </div>
                    </div>
                </div>

                <div class="team-record-card">
                    <div class="record-title">Form (letzte 5)</div>
                    <div class="form-indicator">
                        <?php foreach ($team['form'] as $result): ?>
                            <span class="form-dot <?php echo $result === 'W' ? 'win' : 'loss'; ?>" title="<?php echo $result === 'W' ? 'Win' : 'Loss'; ?>"></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="team-record-card">
                    <div class="record-title">Liga Ranking</div>
                    <div class="record-val" style="font-size: 1.8rem;"><?php echo htmlspecialchars($team['ranking'], ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            </aside>
        </div>

        <div class="text-center mb-8 animate-on-scroll">
            <h2 class="section-title">Aktives Roster</h2>
        </div>
        <div class="team-grid animate-on-scroll">
            <?php foreach ($team['players'] as $player): ?>
                <article class="team-card-wrap" data-team="<?php echo htmlspecialchars($team_slug, ENT_QUOTES, 'UTF-8'); ?>">
                    <a href="player-detail.php?player=<?php echo urlencode($player['slug']); ?>" class="team-card" style="display: block; text-decoration: none;">
                        <div class="team-image-container">
                            <svg width="100%" height="100%" viewBox="0 0 100 120" xmlns="http://www.w3.org/2000/svg">
                                <rect width="100%" height="100%" fill="#0a0a0f"/>
                                <circle cx="50" cy="45" r="22" fill="#12121a" stroke="var(--accent-primary)" stroke-width="0.5"/>
                                <path d="M20 100 C 20 80, 80 80, 80 100" fill="#12121a" stroke="var(--accent-primary)" stroke-width="0.5"/>
                                <text x="50" y="112" fill="var(--text-secondary)" font-family="Orbitron" font-size="6" text-anchor="middle"><?php echo htmlspecialchars($player['nation'], ENT_QUOTES, 'UTF-8'); ?></text>
                            </svg>
                        </div>
                        <div class="team-overlay">
                            <div class="player-ign"><?php echo htmlspecialchars($player['ign'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="player-role"><?php echo htmlspecialchars($player['role'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <p style="color: var(--text-secondary); margin-bottom: 0.6rem; font-size: 0.85rem;"><?php echo htmlspecialchars($player['stats'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <div class="team-socials"><span style="color: var(--accent-primary); font-size: 0.75rem; text-transform: uppercase;">Profil ansehen &rarr;</span></div>
                        </div>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="staff-section animate-on-scroll">
            <div class="text-center mb-8"><h2 class="section-title">Staff</h2></div>
            <div class="staff-grid">
                <?php foreach ($team['staff'] as $member): ?>
                    <article class="staff-card">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" class="staff-photo" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="12" r="12" fill="var(--bg-tertiary)"/>
                            <circle cx="12" cy="9" r="4" fill="var(--accent-secondary)"/>
                            <path d="M6 18 C 6 15, 18 15, 18 18" fill="none" stroke="var(--accent-secondary)" stroke-width="2"/>
                        </svg>
                        <div class="staff-name"><?php echo htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                        <div class="staff-title"><?php echo htmlspecialchars($member['role'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <section class="achievements-timeline-wrap animate-on-scroll">
            <h2 class="section-title">Achievements</h2>
            <div class="team-achievements-timeline">
                <?php foreach ($team['achievements'] as $achievement): ?>
                    <article class="timeline-item">
                        <span class="timeline-dot"></span>
                        <div class="timeline-year"><?php echo htmlspecialchars($achievement['year'], ENT_QUOTES, 'UTF-8'); ?></div>
                        <div class="timeline-title"><?php echo htmlspecialchars($achievement['title'], ENT_QUOTES, 'UTF-8'); ?></div>
                        <div class="timeline-desc"><?php echo htmlspecialchars($achievement['desc'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="team-recent-matches animate-on-scroll">
            <div class="text-center mb-8"><h2 class="section-title">Letzte Matches</h2></div>
            <div class="recent-match-list-grid">
                <?php foreach ($team['recent_matches'] as $match): ?>
                    <a href="match-detail.php?match=<?php echo urlencode($match['id']); ?>" class="match-card <?php echo $match['result'] === 'W' ? 'win-card' : 'loss-card'; ?>" style="text-decoration: none; display: block;">
                        <div class="match-card-header">
                            <span><?php echo htmlspecialchars($match['event'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span><?php echo $match['result'] === 'W' ? 'Win' : 'Loss'; ?></span>
                        </div>
                        <div class="match-card-versus">
                            <div class="match-card-team"><span>NEXUS</span></div>
                            <div class="match-card-score <?php echo $match['result'] === 'W' ? 'win' : 'loss'; ?>"><?php echo htmlspecialchars($match['score'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="match-card-team"><span><?php echo htmlspecialchars($match['opponent'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
