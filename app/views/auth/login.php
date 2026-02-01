<?php
$title = 'Anmelden - Grüne Jugend Weilheim-Schongau';
$extraCss = ['auth.css'];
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
            <h1>Anmelden</h1>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" action="/login" class="auth-form">
                <div class="form-group">
                    <label for="email">E-Mail</label>
                    <input type="email" id="email" name="email" required
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="password">Passwort</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Anmelden</button>
            </form>

            <div class="auth-links">
                <p>Noch kein Konto? <a href="/register">Jetzt registrieren</a></p>
                <p><a href="/">← Zurück zur Startseite</a></p>
            </div>
        </div>
    </div>
</body>
</html>
