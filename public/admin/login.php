<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once dirname(__DIR__, 2) . '/app/Config/Database.php';

if (!empty($_SESSION['pafic_admin_id'])) {
    header('Location: offres.php');
    exit;
}

if (empty($_SESSION['csrf_admin_login'])) {
    $_SESSION['csrf_admin_login'] = bin2hex(random_bytes(32));
}

$error = null;
$emailValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token      = (string) ($_POST['csrf_token'] ?? '');
    $emailValue = trim((string) ($_POST['email'] ?? ''));
    $pass       = (string) ($_POST['password'] ?? '');

    if (!hash_equals($_SESSION['csrf_admin_login'], $token)) {
        $error = 'Session expirée, veuillez recharger la page.';
    } else {
        $pdo  = \App\Config\Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, nom, email, password_hash FROM admins WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $emailValue]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($pass, (string) $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['pafic_admin_id']  = (int) $admin['id'];
            $_SESSION['pafic_admin_nom'] = (string) $admin['nom'];
            header('Location: offres.php');
            exit;
        }
        $error = 'Identifiants administrateur invalides.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin — PAFIC SARL</title>
    <script>
        try {
            if (localStorage.getItem('pafic_theme_mode') === 'dark') {
                document.documentElement.classList.add('pafic-dark');
                document.documentElement.setAttribute('data-bs-theme', 'dark');
            }
        } catch (e) {}
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/pafic.css" rel="stylesheet">
</head>
<body class="pafic-auth-body">
    <div class="auth-bg" aria-hidden="true">
        <div class="auth-grid"></div>
        <div class="auth-orb auth-orb--1"></div>
        <div class="auth-orb auth-orb--2"></div>
        <div class="auth-orb auth-orb--3"></div>
    </div>

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="auth-brand">
                    <div class="auth-brand-badge">P</div>
                    <div>
                        <h1 class="auth-title">Connexion Admin</h1>
                        <p class="auth-subtitle">PAFIC SARL · Espace Recrutement</p>
                    </div>
                </div>
                <button type="button" id="auth-theme-btn" class="theme-mini-btn" aria-label="Basculer le thème">
                    Thème
                </button>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" class="d-grid gap-3" autocomplete="on">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_admin_login']) ?>">

                <div>
                    <label for="admin-email" class="form-label">Adresse e-mail professionnelle</label>
                    <div class="input-group-auth">
                        <input id="admin-email"
                               type="email"
                               name="email"
                               class="auth-input"
                               value="<?= htmlspecialchars($emailValue) ?>"
                               placeholder="admin@pafic.cm"
                               required
                               autofocus>
                    </div>
                </div>

                <div>
                    <label for="admin-password" class="form-label">Mot de passe</label>
                    <div class="input-group-auth">
                        <input id="admin-password"
                               type="password"
                               name="password"
                               class="auth-input"
                               placeholder="••••••••••••"
                               required>
                        <button type="button"
                                class="auth-eye-btn"
                                id="toggle-password"
                                aria-label="Afficher ou masquer le mot de passe">
                            <svg id="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-auth-submit mt-2">
                    Accéder au tableau de bord
                </button>
            </form>

            <div class="auth-footer-links">
                <a href="../index.php">← Retour au site</a>
                <a href="../carrieres.php">Page Carrières</a>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const passInput = document.getElementById('admin-password');
            const toggleBtn = document.getElementById('toggle-password');
            toggleBtn?.addEventListener('click', () => {
                if (!passInput) return;
                passInput.type = passInput.type === 'password' ? 'text' : 'password';
            });

            const themeBtn = document.getElementById('auth-theme-btn');
            const root = document.documentElement;
            const syncLabel = () => {
                if (!themeBtn) return;
                themeBtn.textContent = root.classList.contains('pafic-dark') ? '☀️ Clair' : '🌙 Sombre';
            };
            syncLabel();

            themeBtn?.addEventListener('click', () => {
                const isDark = root.classList.toggle('pafic-dark');
                root.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
                try {
                    localStorage.setItem('pafic_theme_mode', isDark ? 'dark' : 'light');
                } catch (e) {}
                syncLabel();
            });
        })();
    </script>
</body>
</html>