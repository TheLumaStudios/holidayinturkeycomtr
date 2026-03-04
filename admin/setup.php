<?php
// admin/setup.php - First-time database setup and admin user creation
require_once __DIR__ . '/../includes/db.php';

// If admin already exists, redirect to login
if (db_ready()) {
    header('Location: /admin/');
    exit;
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (strlen($username) < 3) {
        $error = 'Kullanici adi en az 3 karakter olmali.';
    } elseif (strlen($password) < 6) {
        $error = 'Sifre en az 6 karakter olmali.';
    } elseif ($password !== $password2) {
        $error = 'Sifreler eslesmiyor.';
    } else {
        try {
            $db = get_db();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);
            $success = true;
        } catch (Exception $e) {
            $error = 'Bir hata olustu: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Kurulumu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/admin/assets/admin.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            <h1>Admin Kurulumu</h1>
        </div>

        <?php if ($success): ?>
            <div class="alert alert--success">
                Admin hesabi olusturuldu! Simdi giris yapabilirsiniz.
            </div>
            <a href="/admin/" class="btn btn--full">Giris Sayfasina Git</a>
        <?php else: ?>
            <p class="auth-desc">Yonetim paneline erisim icin ilk admin hesabinizi olusturun.</p>

            <?php if ($error): ?>
                <div class="alert alert--error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="username">Kullanici Adi</label>
                    <input type="text" id="username" name="username" required minlength="3"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                           placeholder="admin">
                </div>
                <div class="form-group">
                    <label for="password">Sifre</label>
                    <input type="password" id="password" name="password" required minlength="6"
                           placeholder="En az 6 karakter">
                </div>
                <div class="form-group">
                    <label for="password2">Sifre Tekrar</label>
                    <input type="password" id="password2" name="password2" required minlength="6"
                           placeholder="Sifreyi tekrar girin">
                </div>
                <button type="submit" class="btn btn--full">Hesap Olustur</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
