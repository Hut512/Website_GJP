<?php
$title = 'Admin Dashboard - Grüne Jugend Weilheim-Schongau';
$extraCss = ['auth.css', 'admin.css'];
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="<?php echo asset('css/styles.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/auth.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">
                <span class="logo-text">GRÜNE JUGEND</span>
                <span class="logo-text">Weilheim-Schongau</span>
            </div>
            <ul class="nav-links">
                <li><a href="/">Startseite</a></li>
                <li><a href="/dashboard">Dashboard</a></li>
                <li><a href="/admin" class="active">Admin</a></li>
                <li><a href="/logout">Abmelden</a></li>
            </ul>
        </nav>
    </header>

    <div class="admin-layout">
        <aside class="admin-sidebar">
            <nav class="admin-nav">
                <a href="/admin" class="admin-nav-item active">
                    <span class="nav-icon">📊</span>
                    Dashboard
                </a>
                <a href="/admin/users" class="admin-nav-item">
                    <span class="nav-icon">👥</span>
                    Benutzer
                </a>
            </nav>
        </aside>

        <main class="admin-main">
            <div class="admin-header">
                <h1>Admin Dashboard</h1>
                <p>Übersicht über Ihre Website</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-content">
                        <span class="stat-value"><?php echo $stats['total_users']; ?></span>
                        <span class="stat-label">Benutzer gesamt</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-content">
                        <span class="stat-value"><?php echo $stats['active_users']; ?></span>
                        <span class="stat-label">Aktive Benutzer</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">🛡️</div>
                    <div class="stat-content">
                        <span class="stat-value"><?php echo $stats['admin_count']; ?></span>
                        <span class="stat-label">Administratoren</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📈</div>
                    <div class="stat-content">
                        <span class="stat-value"><?php echo $stats['new_users_month']; ?></span>
                        <span class="stat-label">Neue Benutzer (Monat)</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">🔐</div>
                    <div class="stat-content">
                        <span class="stat-value"><?php echo $stats['recent_logins']; ?></span>
                        <span class="stat-label">Anmeldungen (24h)</span>
                    </div>
                </div>

                <div class="stat-card stat-warning">
                    <div class="stat-icon">⚠️</div>
                    <div class="stat-content">
                        <span class="stat-value"><?php echo $stats['failed_logins']; ?></span>
                        <span class="stat-label">Fehlgeschlagene Anmeldungen (24h)</span>
                    </div>
                </div>
            </div>

            <section class="admin-section">
                <div class="section-header">
                    <h2>Neueste Benutzer</h2>
                    <a href="/admin/users" class="btn btn-small">Alle anzeigen</a>
                </div>

                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>E-Mail</th>
                                <th>Rolle</th>
                                <th>Registriert</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentUsers as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $user['role']; ?>">
                                        <?php echo $user['role'] === 'admin' ? 'Admin' : 'Benutzer'; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
