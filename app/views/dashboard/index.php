<?php
$title = 'Dashboard - Grüne Jugend Weilheim-Schongau';
$showNav = true;
$showFooter = true;
$navItems = [
    ['url' => '/', 'label' => 'Startseite'],
    ['url' => '/dashboard', 'label' => 'Dashboard', 'active' => true],
];
if (isAdmin()) {
    $navItems[] = ['url' => '/admin', 'label' => 'Admin'];
}
$navItems[] = ['url' => '/logout', 'label' => 'Abmelden'];
$extraCss = ['auth.css'];

ob_start();
?>

<main class="dashboard-main">
    <div class="container">
        <div class="dashboard-header">
            <h1>Willkommen, <?php echo htmlspecialchars($user['name']); ?>!</h1>
            <p class="user-role">
                <?php echo $user['role'] === 'admin' ? 'Administrator' : 'Mitglied'; ?>
            </p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="dashboard-grid">
            <section class="dashboard-card">
                <h2>Mein Profil</h2>
                <form method="POST" action="/dashboard/profile" class="profile-form">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name"
                               value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">E-Mail</label>
                        <input type="email" id="email" name="email"
                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Profil speichern</button>
                </form>
            </section>

            <section class="dashboard-card">
                <h2>Passwort ändern</h2>
                <form method="POST" action="/dashboard/password" class="password-form">
                    <div class="form-group">
                        <label for="current_password">Aktuelles Passwort</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">Neues Passwort</label>
                        <input type="password" id="new_password" name="new_password" required minlength="8">
                        <small>Mindestens 8 Zeichen</small>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Passwort bestätigen</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Passwort ändern</button>
                </form>
            </section>

            <section class="dashboard-card">
                <h2>Kontoinformationen</h2>
                <div class="info-list">
                    <div class="info-item">
                        <span class="info-label">Mitglied seit</span>
                        <span class="info-value"><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Letzte Anmeldung</span>
                        <span class="info-value">
                            <?php echo $user['last_login'] ? date('d.m.Y H:i', strtotime($user['last_login'])) : 'Nie'; ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Kontoart</span>
                        <span class="info-value"><?php echo $user['role'] === 'admin' ? 'Administrator' : 'Standardbenutzer'; ?></span>
                    </div>
                </div>
            </section>

            <?php if (isAdmin()): ?>
            <section class="dashboard-card admin-quick-links">
                <h2>Admin-Bereich</h2>
                <p>Als Administrator haben Sie Zugriff auf erweiterte Funktionen.</p>
                <a href="/admin" class="btn btn-primary">Zum Admin-Bereich</a>
            </section>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';
?>
