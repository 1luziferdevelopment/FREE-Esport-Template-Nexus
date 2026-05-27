<?php
/**
 * NEXUS Esports - Central Configuration File
 */

// General Site Info
define('ORG_NAME', 'NEXUS Esports');
define('SITE_TAGLINE', 'The Future of Gaming is Now');
define('FOUNDED_YEAR', 2024);
define('CONTACT_EMAIL', 'contact@nexus-esports.gg');
define('MERCH_SHOP_URL', 'https://shop.nexus-esports.gg');

// Social Media Links
$social_links = [
    'twitter'   => 'https://x.com/nexus_esports',
    'discord'   => 'https://discord.gg/nexus-esports',
    'twitch'    => 'https://twitch.tv/nexus_esports',
    'youtube'   => 'https://youtube.com/nexus_esports',
    'instagram' => 'https://instagram.com/nexus_esports'
];

// Discord Server Widget Configurations
define('DISCORD_WIDGET_ID', '1154378902345125902'); // Example widget ID
define('DISCORD_INVITE_CODE', 'nexus-esports');

// Active Navigation Menu Array
// Structure: 'Filename' => ['Display Name', 'Icon SVG or class']
$nav_menu = [
    'index.php'    => 'Home',
    'about.php'    => 'About',
    'team.php'     => 'Team',
    'matches.php'  => 'Matches',
    'standings.php' => 'Standings',
    'components.php' => 'Components',
    'news.php'     => 'News',
    'partners.php' => 'Partners',
    'gallery.php'  => 'Gallery',
    'contact.php'  => 'Contact'
];

// Helper function to check active page
function is_page_active($page_filename) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return ($current_page === $page_filename) ? 'active' : '';
}
?>
