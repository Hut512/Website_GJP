<?php
$title = 'Newsletter Abmeldung - Grüne Jugend Weilheim-Schongau';
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="<?php echo asset('css/styles.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/auth.css'); ?>">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-logo">
                <span>GRÜNE JUGEND</span>
                <span>Weilheim-Schongau</span>
            </div>
            <h1>Newsletter Abmeldung</h1>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php else: ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="auth-links">
                <p><a href="/">← Zurück zur Startseite</a></p>
            </div>
        </div>
    </div>
</body>
</html>
