<?php
// admin/index.php - Admin router (setup / login / redirect to dashboard)
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/auth.php';

// If DB not ready, redirect to setup
if (!db_ready()) {
    header('Location: /admin/setup.php');
    exit;
}

// If already logged in, go to dashboard
if (admin_logged_in()) {
    header('Location: /admin/dashboard.php');
    exit;
}

// Show login page
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Giris</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/admin/assets/admin.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            <h1>Yonetim Paneli</h1>
        </div>

        <?php if ($error): ?>
            <div class="alert alert--error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/admin/auth.php" class="auth-form">
            <input type="hidden" name="action" value="login">
            <div class="form-group">
                <label for="username">Kullanici Adi</label>
                <input type="text" id="username" name="username" required autofocus placeholder="admin">
            </div>
            <div class="form-group">
                <label for="password">Sifre</label>
                <input type="password" id="password" name="password" required placeholder="Sifreniz">
            </div>
            <button type="submit" class="btn btn--full">Giris Yap</button>
        </form>
    </div>
</body>
</html>
