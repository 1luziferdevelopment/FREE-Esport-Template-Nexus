<?php
require_once __DIR__ . '/config.php';
$current_filename = basename($_SERVER['PHP_SELF']);
$is_component_page = $current_filename === 'components.php' || strpos($current_filename, 'component-') === 0;
?>
    <!-- Footer Section -->
    <footer style="background-color: var(--bg-secondary); border-top: 1px solid rgba(255, 255, 255, 0.05); padding: 50px 0 30px; margin-top: auto; position: relative; z-index: 10;">
        <div class="container">
            <div class="grid grid-3" style="margin-bottom: 40px;">
                <!-- About Block -->
                <div>
                    <h3 style="font-size: 1.25rem; margin-bottom: 1.5rem; color: #ffffff; font-family: var(--font-heading);">
                        Über <?php echo ORG_NAME; ?>
                    </h3>
                    <p style="font-size: 0.95rem; line-height: 1.6; color: var(--text-secondary); margin-bottom: 1.5rem;">
                        NEXUS Esports ist eine führende europäische Esport-Organisation. Gegründet im Jahr <?php echo FOUNDED_YEAR; ?>, streben wir nach Spitzenleistungen in verschiedenen Titeln und verbinden Gamer weltweit.
                    </p>
                    <div class="social-icons">
                        <?php if (!empty($social_links['twitter'])): ?>
                            <a href="<?php echo $social_links['twitter']; ?>" target="_blank" class="social-link" aria-label="Twitter / X" id="footer-social-twitter">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.6.75Zm-.86 13.028h1.36L4.323 2.145H2.865l8.875 11.633Z"/></svg>
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($social_links['discord'])): ?>
                            <a href="<?php echo $social_links['discord']; ?>" target="_blank" class="social-link" aria-label="Discord" id="footer-social-discord">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M13.54 2.096A13.513 13.513 0 0 0 10.258.75a.071.071 0 0 0-.076.035c-.141.25-.3.569-.408.823a12.476 12.476 0 0 0-3.548 0 11.213 11.213 0 0 0-.412-.823.072.072 0 0 0-.076-.035A13.513 13.513 0 0 0 2.457 2.097a.072.072 0 0 0-.033.027c-2.316 3.496-2.953 6.904-1.643 10.274a.079.079 0 0 0 .03.047 13.593 13.593 0 0 0 4.09 2.08.077.077 0 0 0 .084-.027c.308-.42.585-.867.828-1.34a.075.075 0 0 0-.041-.105 8.946 8.946 0 0 1-1.272-.61.074.074 0 0 1-.008-.124c.085-.064.17-.129.25-.195a.074.074 0 0 1 .077-.01c2.685 1.233 5.586 1.233 8.23 0a.074.074 0 0 1 .078.009c.08.066.166.13.251.196a.075.075 0 0 1-.006.124 9.048 9.048 0 0 1-1.273.61.075.075 0 0 0-.041.106c.244.474.52.92.828 1.34a.078.078 0 0 0 .085.028 13.578 13.578 0 0 0 4.103-2.08.078.078 0 0 0 .029-.047c1.458-3.957.518-7.318-1.644-10.274a.072.072 0 0 0-.032-.027ZM5.787 9.873c-.808 0-1.472-.747-1.472-1.661 0-.915.651-1.662 1.472-1.662.82 0 1.48.747 1.472 1.662 0 .914-.652 1.661-1.472 1.661Zm5.016 0c-.808 0-1.472-.747-1.472-1.661 0-.915.652-1.662 1.472-1.662.82 0 1.48.747 1.472 1.662 0 .914-.652 1.661-1.472 1.661Z"/></svg>
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($social_links['twitch'])): ?>
                            <a href="<?php echo $social_links['twitch']; ?>" target="_blank" class="social-link" aria-label="Twitch" id="footer-social-twitch">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M3.857 0 1 2.857v10.286h3.429V16l2.857-2.857H9.57L14.714 8V0H3.857Zm9.714 7.429-2.285 2.285H9l-2 2v-2H4.429V1.143h9.142v6.286Zm-1.714-3.429h-1.143v2.286h1.143V4Zm-3.429 0H7.286v2.286h1.143V4Z"/></svg>
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($social_links['youtube'])): ?>
                            <a href="<?php echo $social_links['youtube']; ?>" target="_blank" class="social-link" aria-label="YouTube" id="footer-social-youtube">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.007 2.007 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.007 2.007 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31.4 31.4 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.007 2.007 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A99.788 99.788 0 0 1 7.858 2h.193zM6.4 5.209v4.818l4.157-2.408L6.4 5.209z"/></svg>
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($social_links['instagram'])): ?>
                            <a href="<?php echo $social_links['instagram']; ?>" target="_blank" class="social-link" aria-label="Instagram" id="footer-social-instagram">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.917 3.917 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.444-.048-3.298c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0H8zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Navigation Quick Links -->
                <div style="padding-left: 20px;">
                    <h3 style="font-size: 1.25rem; margin-bottom: 1.5rem; color: #ffffff; font-family: var(--font-heading);">
                        Navigation
                    </h3>
                    <ul style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <?php foreach ($nav_menu as $file => $name): ?>
                            <li>
                                <a href="<?php echo $file; ?>" style="font-size: 0.95rem; color: var(--text-secondary); text-transform: uppercase; font-family: var(--font-heading); letter-spacing: 0.5px;" id="footer-nav-link-<?php echo strtolower($name); ?>">
                                    <?php echo $name; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                        <li>
                            <a href="<?php echo MERCH_SHOP_URL; ?>" target="_blank" style="font-size: 0.95rem; color: var(--accent-primary); text-transform: uppercase; font-family: var(--font-heading); letter-spacing: 0.5px; text-shadow: 0 0 5px rgba(0, 240, 255, 0.2);" id="footer-nav-link-shop">
                                Merch-Shop
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Discord Server Widget -->
                <div>
                    <h3 style="font-size: 1.25rem; margin-bottom: 1.5rem; color: #ffffff; font-family: var(--font-heading);">
                        Discord Server
                    </h3>
                    <iframe src="https://discord.com/widget?id=<?php echo DISCORD_WIDGET_ID; ?>&theme=dark" width="100%" height="150" allowtransparency="true" frameborder="0" sandbox="allow-popups allow-popups-to-escape-sandbox allow-same-origin allow-scripts" style="border: 1px solid rgba(255,255,255,0.05); border-radius: 4px;"></iframe>
                </div>
            </div>

            <!-- Bottom Copyright / Back to Top -->
            <div style="border-top: 1px solid rgba(255, 255, 255, 0.05); padding-top: 25px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <p style="font-size: 0.875rem; color: var(--text-secondary); margin: 0;">
                    &copy; <?php echo date('Y'); ?> <?php echo ORG_NAME; ?>. Alle Rechte vorbehalten.
                </p>
                <button id="back-to-top" style="background-color: var(--bg-tertiary); border: 1px solid rgba(255,255,255,0.1); color: var(--accent-primary); width: 40px; height: 40px; border-radius: 4px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all var(--transition-fast);" aria-label="Zurück nach oben">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M8 12a.5.5 0 0 0 .5-.5V5.707l2.146 2.147a.5.5 0 0 0 .708-.708l-3-3a.5.5 0 0 0-.708 0l-3 3a.5.5 0 1 0 .708.708L7.5 5.707V11.5a.5.5 0 0 0 .5.5z"/></button>
            </div>
        </div>
    </footer>

    <!-- Global Javascript -->
    <script src="js/main.js"></script>
    
    <!-- Page Specific Javascript -->
    <?php if ($current_filename === 'index.php' || $current_filename === ''): ?>
        <script src="js/particles.js"></script>
    <?php elseif ($current_filename === 'gallery.php'): ?>
        <script src="js/gallery.js"></script>
    <?php elseif ($current_filename === 'match-detail.php' || $current_filename === 'standings.php' || $current_filename === 'player-detail.php'): ?>
        <script src="js/match-detail.js"></script>
    <?php endif; ?>

    <?php if ((!empty($include_components_js) && $include_components_js === true) || $is_component_page): ?>
        <script src="js/components.js"></script>
    <?php endif; ?>

</body>
</html>
