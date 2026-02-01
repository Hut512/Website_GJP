<?php
$title = 'Registrieren - Grüne Jugend Weilheim-Schongau';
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
        <div class="auth-box auth-box-wide">
            <div class="auth-logo">
                <span>GRÜNE JUGEND</span>
                <span>Weilheim-Schongau</span>
            </div>
            <h1>Registrieren</h1>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="/register" class="auth-form">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" required
                           value="<?php echo htmlspecialchars($name ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="email">E-Mail</label>
                    <input type="email" id="email" name="email" required
                           value="<?php echo htmlspecialchars($email ?? ''); ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Passwort</label>
                        <input type="password" id="password" name="password" required minlength="8">
                        <small>Mindestens 8 Zeichen</small>
                    </div>

                    <div class="form-group">
                        <label for="password_confirm">Passwort bestätigen</label>
                        <input type="password" id="password_confirm" name="password_confirm" required>
                    </div>
                </div>

                <div class="form-group checkbox">
                    <input type="checkbox" id="privacy" name="privacy" required>
                    <label for="privacy">Ich stimme der <a href="#">Datenschutzerklärung</a> zu</label>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Registrieren</button>
            </form>

            <div class="auth-links">
                <p>Bereits ein Konto? <a href="/login">Jetzt anmelden</a></p>
                <p><a href="/">← Zurück zur Startseite</a></p>
            </div>
        </div>
    </div>
</body>
</html>
