<?php
require_once '../includes/config.php';
if (isAdmin()) redirect('index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? AND password = MD5(?)");
        $stmt->execute([$username, $password]);
        $admin = $stmt->fetch();

        if ($admin) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            redirect('index.php');
        } else {
            $error = 'Invalid credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - TimePiece</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { display: flex; align-items: center; justify-content: center; min-height: 100vh; background: linear-gradient(135deg, #1a1a2e, #0f3460); }
        .admin-login-box { background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); width: 400px; }
        .admin-login-box h1 { text-align: center; color: #1a1a2e; margin-bottom: 5px; }
        .admin-login-box h1 i { color: #e94560; margin-right: 10px; }
        .admin-login-box p { text-align: center; color: #666; margin-bottom: 30px; font-size: 14px; }
        .admin-login-box .form-group { margin-bottom: 20px; }
        .admin-login-box label { display: block; margin-bottom: 5px; font-weight: 500; }
        .admin-login-box input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 15px; }
        .admin-login-box input:focus { outline: none; border-color: #e94560; }
        .admin-login-box .btn { width: 100%; }
        .admin-login-box .alert { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="admin-login-box">
        <h1><i class="fas fa-clock"></i> TimePiece</h1>
        <p>Admin Panel Login</p>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Login</button>
        </form>
    </div>
</body>
</html>
