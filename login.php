<?php
require_once 'config/db.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid email or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | isoftro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-container">
    <div class="auth-card editorial-shadow">
        <div class="auth-header">
            <h1 style="letter-spacing: -0.05em;">isoftro</h1>
            <div class="font-label" style="color: var(--text-variant); margin-top: 0.5rem;">PROTOCOL ACCESS REQUIRED</div>
        </div>

        <?php if ($error): ?>
            <div style="background: rgba(255, 180, 171, 0.1); color: var(--error); padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; font-size: 0.8rem; text-align: center; border: 1px solid rgba(255, 180, 171, 0.2);">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="font-label" style="font-size: 0.6rem; color: var(--text-variant);">IDENTITY (EMAIL)</label>
                <input type="email" name="email" class="form-input" placeholder="name@isoftware.com" required>
            </div>
            <div class="form-group">
                <label class="font-label" style="font-size: 0.6rem; color: var(--text-variant);">ACCESS KEY (PASSWORD)</label>
                <input type="password" name="password" class="form-input" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top: 1rem; padding: 1rem;">AUTHENTICATE SYSTEM</button>
        </form>
        
        <div style="margin-top: 3rem; text-align: center; font-size: 0.6rem; color: var(--surface-container-highest); letter-spacing: 0.1em; font-family: 'Space Grotesk';">
            ENCRYPTED SESSION // SLS-99-B
        </div>
    </div>
</body>
</html>
