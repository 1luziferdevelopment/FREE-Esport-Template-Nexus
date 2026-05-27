<?php
require_once __DIR__ . '/config.php';
$current_filename = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Title Tag -->
    <title><?php 
        if (isset($custom_page_title) && is_string($custom_page_title) && $custom_page_title !== '') {
            $page_title = $custom_page_title;
        } else {
            $page_title = isset($nav_menu[$current_filename]) ? $nav_menu[$current_filename] : 'Gaming';
        }
        echo $page_title . ' | ' . ORG_NAME; 
    ?></title>
    
    <!-- Meta Description -->
    <meta name="description" content="Offizielle Website von <?php echo ORG_NAME; ?>. <?php echo SITE_TAGLINE; ?>. Erfahre mehr über unsere Teams, Matches, News und Events.">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="http://<?php echo $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:title" content="<?php echo $page_title . ' | ' . ORG_NAME; ?>">
    <meta property="og:description" content="Offizielle Website von <?php echo ORG_NAME; ?>. <?php echo SITE_TAGLINE; ?>. Erfahre mehr über unsere Teams, Matches, News und Events.">
    <meta property="og:image" content="http://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/og-image.jpg">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="http://<?php echo $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="twitter:title" content="<?php echo $page_title . ' | ' . ORG_NAME; ?>">
    <meta property="twitter:description" content="Offizielle Website von <?php echo ORG_NAME; ?>. <?php echo SITE_TAGLINE; ?>. Erfahre mehr über unsere Teams, Matches, News und Events.">
    <meta property="twitter:image" content="http://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/images/og-image.jpg">

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico" type="image/x-icon">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700;900&family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    
    <!-- Core CSS Files -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/animations.css">
    
    <!-- Page Specific CSS Files -->
    <?php if ($current_filename === 'index.php' || $current_filename === ''): ?>
        <link rel="stylesheet" href="css/pages/hero.css">
        <link rel="stylesheet" href="css/pages/matches.css">
        <link rel="stylesheet" href="css/pages/news.css">
    <?php elseif ($current_filename === 'team.php' || $current_filename === 'team-detail.php'): ?>
        <link rel="stylesheet" href="css/pages/team.css">
    <?php elseif ($current_filename === 'player-detail.php'): ?>
        <link rel="stylesheet" href="css/pages/player-detail.css">
    <?php elseif ($current_filename === 'matches.php' || $current_filename === 'match-detail.php'): ?>
        <link rel="stylesheet" href="css/pages/matches.css">
    <?php elseif ($current_filename === 'standings.php'): ?>
        <link rel="stylesheet" href="css/pages/standings.css">
    <?php elseif ($current_filename === 'news.php' || $current_filename === 'news-article.php'): ?>
        <link rel="stylesheet" href="css/pages/news.css">
    <?php elseif ($current_filename === 'gallery.php'): ?>
        <link rel="stylesheet" href="css/pages/gallery.css">
    <?php elseif ($current_filename === 'contact.php'): ?>
        <link rel="stylesheet" href="css/pages/contact.css">
    <?php endif; ?>
</head>
<body>

    <!-- Sticky Navbar -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <!-- Logo -->
            <a href="index.php" class="logo" id="nav-logo">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right: 5px;">
                    <path d="M12 2L2 22H7L12 12L17 22H22L12 2Z" fill="url(#logo-grad)"/>
                    <defs>
                        <linearGradient id="logo-grad" x1="2" y1="12" x2="22" y2="12" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#00f0ff" />
                            <stop offset="1" stop-color="#0080ff" />
                        </linearGradient>
                    </defs>
                </svg>
                <span>NEXUS</span>Esports
            </a>

            <!-- Navigation Links -->
            <div class="nav-menu" id="nav-menu">
                <?php foreach ($nav_menu as $file => $name): ?>
                    <div class="nav-item">
                        <a href="<?php echo $file; ?>" class="nav-link <?php echo is_page_active($file); ?>" id="nav-link-<?php echo strtolower($name); ?>">
                            <?php echo $name; ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Hamburger Icon (Mobile) -->
            <button class="hamburger" id="hamburger-btn" aria-label="Menü öffnen" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>
