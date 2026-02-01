<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Bündnis 90/Die Grünen'; ?></title>
    <link rel="stylesheet" href="<?php echo asset('css/styles.css'); ?>">
    <?php if (isset($extraCss)): ?>
        <?php foreach ($extraCss as $css): ?>
            <link rel="stylesheet" href="<?php echo asset('css/' . $css); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <?php if (isset($showNav) && $showNav): ?>
    <header>
        <nav class="navbar">
            <div class="logo">
                <span class="logo-text">GRÜNE JUGEND</span>
                <span class="logo-text">Weilheim-Schongau</span>
            </div>
            <button class="mobile-menu-btn" aria-label="Menü öffnen">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <ul class="nav-links">
                <?php if (isset($navItems)): ?>
                    <?php foreach ($navItems as $item): ?>
                        <li>
                            <a href="<?php echo $item['url']; ?>"
                               class="<?php echo isset($item['class']) ? $item['class'] : ''; ?>
                                      <?php echo (isset($item['active']) && $item['active']) ? 'active' : ''; ?>">
                                <?php echo $item['label']; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <?php endif; ?>

    <?php echo $content; ?>

    <?php if (isset($showFooter) && $showFooter): ?>
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <span>GRÜNE JUGEND</span>
                    <span>Weilheim-Schongau</span>
                </div>
                <div class="footer-links">
                    <a href="#">Impressum</a>
                    <a href="#">Datenschutz</a>
                </div>
                <p class="copyright">© <?php echo date('Y'); ?> Grüne Jugend Weilheim-Schongau</p>
            </div>
        </div>
    </footer>
    <?php endif; ?>

    <script src="<?php echo asset('js/script.js'); ?>"></script>
</body>
</html>
