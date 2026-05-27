<?php
$requested_league = strtolower((string)($_GET['league'] ?? 'vct-emea'));
$league_slug = preg_replace('/[^a-z0-9-]/', '', $requested_league);

$leagues = [
    'vct-emea' => ['name' => 'VALORANT Champions Tour - EMEA', 'season' => 'Split 2 | 2026'],
    'prime-league' => ['name' => 'Prime League - Division 1', 'season' => 'Summer Split | 2026'],
    'esl-meisterschaft' => ['name' => 'ESL Meisterschaft', 'season' => 'Season 2026']
];

if (!isset($leagues[$league_slug])) {
    $league_slug = 'vct-emea';
}

$rows = [
    ['league' => 'vct-emea', 'rank' => 1, 'team' => 'Apex Predators', 'team_slug' => 'valorant', 'wins' => 15, 'losses' => 3, 'kills' => 1298, 'deaths' => 1092, 'assists' => 615, 'kdar' => 1.19, 'dmg' => 254310, 'heal' => 14870, 'streak' => 'W4', 'record' => '15-3'],
    ['league' => 'vct-emea', 'rank' => 2, 'team' => 'NEXUS Esports', 'team_slug' => 'valorant', 'wins' => 14, 'losses' => 4, 'kills' => 1241, 'deaths' => 1119, 'assists' => 590, 'kdar' => 1.11, 'dmg' => 246980, 'heal' => 13922, 'streak' => 'W3', 'record' => '14-4', 'highlight' => true],
    ['league' => 'vct-emea', 'rank' => 3, 'team' => 'Fenix Gaming', 'team_slug' => 'valorant', 'wins' => 12, 'losses' => 6, 'kills' => 1188, 'deaths' => 1132, 'assists' => 544, 'kdar' => 1.05, 'dmg' => 234601, 'heal' => 12084, 'streak' => 'L1', 'record' => '12-6'],
    ['league' => 'vct-emea', 'rank' => 4, 'team' => 'ZEN', 'team_slug' => 'valorant', 'wins' => 11, 'losses' => 7, 'kills' => 1160, 'deaths' => 1158, 'assists' => 518, 'kdar' => 1.00, 'dmg' => 228420, 'heal' => 11244, 'streak' => 'W2', 'record' => '11-7'],
    ['league' => 'prime-league', 'rank' => 1, 'team' => 'Unicorns', 'team_slug' => 'lol', 'wins' => 13, 'losses' => 4, 'kills' => 880, 'deaths' => 689, 'assists' => 2011, 'kdar' => 4.19, 'dmg' => 310452, 'heal' => 22331, 'streak' => 'W5', 'record' => '13-4'],
    ['league' => 'prime-league', 'rank' => 2, 'team' => 'NEXUS Esports', 'team_slug' => 'lol', 'wins' => 12, 'losses' => 5, 'kills' => 848, 'deaths' => 722, 'assists' => 1958, 'kdar' => 3.89, 'dmg' => 300884, 'heal' => 21176, 'streak' => 'W2', 'record' => '12-5', 'highlight' => true],
    ['league' => 'prime-league', 'rank' => 3, 'team' => 'SK Prime', 'team_slug' => 'lol', 'wins' => 11, 'losses' => 6, 'kills' => 819, 'deaths' => 761, 'assists' => 1880, 'kdar' => 3.54, 'dmg' => 292700, 'heal' => 20510, 'streak' => 'L2', 'record' => '11-6'],
    ['league' => 'esl-meisterschaft', 'rank' => 1, 'team' => 'BIG Clan', 'team_slug' => 'cs2', 'wins' => 11, 'losses' => 4, 'kills' => 1560, 'deaths' => 1394, 'assists' => 420, 'kdar' => 1.11, 'dmg' => 198773, 'heal' => 0, 'streak' => 'W4', 'record' => '11-4'],
    ['league' => 'esl-meisterschaft', 'rank' => 2, 'team' => 'NEXUS Esports', 'team_slug' => 'cs2', 'wins' => 10, 'losses' => 5, 'kills' => 1499, 'deaths' => 1412, 'assists' => 406, 'kdar' => 1.06, 'dmg' => 191602, 'heal' => 0, 'streak' => 'W3', 'record' => '10-5', 'highlight' => true],
    ['league' => 'esl-meisterschaft', 'rank' => 3, 'team' => 'aTTaX', 'team_slug' => 'cs2', 'wins' => 9, 'losses' => 6, 'kills' => 1438, 'deaths' => 1401, 'assists' => 382, 'kdar' => 1.02, 'dmg' => 185720, 'heal' => 0, 'streak' => 'L1', 'record' => '9-6']
];

$custom_page_title = 'Standings';
require_once 'includes/header.php';
?>

<section class="py-section" style="padding-top: 140px;">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a>
            <span class="separator">&gt;</span>
            <span class="current">Standings</span>
        </nav>

        <div class="flex-between mb-8" style="flex-wrap: wrap; gap: 20px;">
            <div>
                <h1 style="margin-bottom: 0.35rem;"><?php echo htmlspecialchars($leagues[$league_slug]['name'], ENT_QUOTES, 'UTF-8'); ?></h1>
                <p style="font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 1px;"><?php echo htmlspecialchars($leagues[$league_slug]['season'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <div class="tab-nav" style="margin-bottom: 0; border: 0;">
                <?php foreach ($leagues as $slug => $league): ?>
                    <a class="tab-btn <?php echo $slug === $league_slug ? 'active' : ''; ?>" href="standings.php?league=<?php echo urlencode($slug); ?>"><?php echo htmlspecialchars($league['name'], ENT_QUOTES, 'UTF-8'); ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="standings-table-wrap animate-on-scroll">
            <table class="data-table standings-table" id="standings-table">
                <thead>
                    <tr>
                        <th class="sortable-header" data-sort-type="numeric">#</th>
                        <th class="sortable-header">Team</th>
                        <th class="sortable-header" data-sort-type="numeric">W</th>
                        <th class="sortable-header" data-sort-type="numeric">L</th>
                        <th class="sortable-header" data-sort-type="numeric">Kills</th>
                        <th class="sortable-header" data-sort-type="numeric">Deaths</th>
                        <th class="sortable-header" data-sort-type="numeric">Assists</th>
                        <th class="sortable-header" data-sort-type="numeric">KDA.R</th>
                        <th class="sortable-header" data-sort-type="numeric">T.DGM</th>
                        <th class="sortable-header" data-sort-type="numeric">T.HEA</th>
                        <th class="sortable-header">Streak</th>
                        <th class="sortable-header" data-sort-type="numeric">Record</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <?php if ($row['league'] !== $league_slug) { continue; } ?>
                        <?php
                        $rankClass = '';
                        if ($row['rank'] === 1) { $rankClass = 'rank-1'; }
                        if ($row['rank'] === 2) { $rankClass = 'rank-2'; }
                        if ($row['rank'] === 3) { $rankClass = 'rank-3'; }
                        $streakWin = strpos($row['streak'], 'W') === 0;
                        ?>
                        <tr class="standings-row <?php echo !empty($row['highlight']) ? 'highlighted' : ''; ?>">
                            <td><span class="standings-rank <?php echo $rankClass; ?>"><?php echo (int)$row['rank']; ?></span></td>
                            <td class="team-cell"><a href="team-detail.php?team=<?php echo urlencode($row['team_slug']); ?>"><?php echo htmlspecialchars($row['team'], ENT_QUOTES, 'UTF-8'); ?></a></td>
                            <td style="color: var(--success);"><?php echo (int)$row['wins']; ?></td>
                            <td style="color: var(--danger);"><?php echo (int)$row['losses']; ?></td>
                            <td><?php echo (int)$row['kills']; ?></td>
                            <td><?php echo (int)$row['deaths']; ?></td>
                            <td><?php echo (int)$row['assists']; ?></td>
                            <td style="color: <?php echo $row['kdar'] >= 1.1 ? 'var(--accent-primary)' : ($row['kdar'] >= 1.0 ? 'var(--text-primary)' : 'var(--danger)'); ?>;"><?php echo number_format((float)$row['kdar'], 2, '.', ''); ?></td>
                            <td><?php echo (int)$row['dmg']; ?></td>
                            <td><?php echo (int)$row['heal']; ?></td>
                            <td>
                                <span class="streak-badge <?php echo $streakWin ? 'streak-win' : 'streak-loss'; ?>">
                                    <?php if ($streakWin && ((int)substr($row['streak'], 1)) >= 3): ?>
                                        <span aria-hidden="true">&#128293;</span>
                                    <?php endif; ?>
                                    <?php echo htmlspecialchars($row['streak'], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($row['record'], ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <section class="bracket-section animate-on-scroll">
            <h2 class="section-title">Playoff Bracket</h2>
            <div class="playoff-bracket">
                <div class="bracket-round">
                    <div class="bracket-round-title">Semifinals</div>
                    <div class="bracket-match">
                        <div class="bracket-match-team winner"><span class="team-name-inline">NEXUS</span><span class="bracket-score">2</span></div>
                        <div class="bracket-match-team"><span class="team-name-inline">Fenix</span><span class="bracket-score">1</span></div>
                    </div>
                    <div class="bracket-match">
                        <div class="bracket-match-team"><span class="team-name-inline">ZEN</span><span class="bracket-score">0</span></div>
                        <div class="bracket-match-team winner"><span class="team-name-inline">Apex</span><span class="bracket-score">2</span></div>
                    </div>
                </div>
                <div class="bracket-round">
                    <div class="bracket-round-title">Final</div>
                    <div class="bracket-match">
                        <div class="bracket-match-team"><span class="team-name-inline">NEXUS</span><span class="bracket-score">1</span></div>
                        <div class="bracket-match-team winner"><span class="team-name-inline">Apex</span><span class="bracket-score">2</span></div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
