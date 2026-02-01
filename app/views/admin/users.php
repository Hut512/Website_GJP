<?php
$title = 'Benutzerverwaltung - Grüne Jugend Weilheim-Schongau';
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
                <a href="/admin" class="admin-nav-item">
                    <span class="nav-icon">📊</span>
                    Dashboard
                </a>
                <a href="/admin/users" class="admin-nav-item active">
                    <span class="nav-icon">👥</span>
                    Benutzer
                </a>
            </nav>
        </aside>

        <main class="admin-main">
            <div class="admin-header">
                <h1>Benutzerverwaltung</h1>
                <p>Verwalten Sie alle registrierten Benutzer</p>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="admin-toolbar">
                <form method="GET" action="/admin/users" class="search-form">
                    <input type="text" name="search" placeholder="Benutzer suchen..."
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Suchen</button>
                    <?php if ($search): ?>
                        <a href="/admin/users" class="btn btn-secondary">Zurücksetzen</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>E-Mail</th>
                            <th>Rolle</th>
                            <th>Status</th>
                            <th>Registriert</th>
                            <th>Aktionen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <form method="POST" action="/admin/users/role" class="inline-form">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <select name="role" onchange="this.form.submit()" class="role-select">
                                        <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>Benutzer</option>
                                        <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $user['is_active'] ? 'active' : 'inactive'; ?>">
                                    <?php echo $user['is_active'] ? 'Aktiv' : 'Inaktiv'; ?>
                                </span>
                            </td>
                            <td><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></td>
                            <td class="actions">
                                <form method="POST" action="/admin/users/toggle" class="inline-form">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" class="btn btn-small btn-<?php echo $user['is_active'] ? 'warning' : 'success'; ?>">
                                        <?php echo $user['is_active'] ? 'Deaktivieren' : 'Aktivieren'; ?>
                                    </button>
                                </form>

                                <button type="button" class="btn btn-small btn-secondary"
                                        onclick="showResetModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['name']); ?>')">
                                    Passwort
                                </button>

                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <form method="POST" action="/admin/users/delete" class="inline-form"
                                      onsubmit="return confirm('Möchten Sie diesen Benutzer wirklich löschen?');">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" class="btn btn-small btn-danger">Löschen</button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if (!$search && $totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="/admin/users?page=<?php echo $page - 1; ?>" class="btn btn-small">← Zurück</a>
                <?php endif; ?>

                <span class="page-info">Seite <?php echo $page; ?> von <?php echo $totalPages; ?></span>

                <?php if ($page < $totalPages): ?>
                    <a href="/admin/users?page=<?php echo $page + 1; ?>" class="btn btn-small">Weiter →</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Password Reset Modal -->
    <div id="resetModal" class="modal" style="display: none;">
        <div class="modal-content">
            <h3>Passwort zurücksetzen</h3>
            <p>Neues Passwort für <strong id="resetUsername"></strong>:</p>
            <form method="POST" action="/admin/users/password">
                <input type="hidden" name="user_id" id="resetUserId">
                <div class="form-group">
                    <input type="password" name="new_password" required minlength="8"
                           placeholder="Neues Passwort (min. 8 Zeichen)">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeResetModal()">Abbrechen</button>
                    <button type="submit" class="btn btn-primary">Zurücksetzen</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showResetModal(userId, username) {
            document.getElementById('resetUserId').value = userId;
            document.getElementById('resetUsername').textContent = username;
            document.getElementById('resetModal').style.display = 'flex';
        }

        function closeResetModal() {
            document.getElementById('resetModal').style.display = 'none';
        }

        document.getElementById('resetModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeResetModal();
            }
        });
    </script>
</body>
</html>
