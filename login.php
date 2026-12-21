<?php
require_once 'config/config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([trim($_POST['email'])]);
    $user = $stmt->fetch();

    if ($user && $_POST['password'] === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        redirect('dashboard.php');
    } else {
        $error = "Invalid email or password! (Default: admin@helpdesk.com / password123)";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Helpdesk System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%); font-family: 'Inter', sans-serif; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { border: none; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.08); background: #ffffff; overflow: hidden; width: 100%; max-width: 420px; }
        .login-header { background: #111827; color: #fff; padding: 2rem; text-align: center; }
        .brand-icon { background: linear-gradient(135deg, #3b82f6, #1d4ed8); width: 50px; height: 50px; display: inline-flex; align-items: center; justify-content: center; border-radius: 12px; color: #fff; font-size: 1.5rem; margin-bottom: 1rem; box-shadow: 0 4px 15px rgba(59,130,246,0.4); }
        .btn-custom { background: linear-gradient(135deg, #3b82f6, #1d4ed8); border: none; font-weight: 600; padding: 0.75rem; border-radius: 10px; color: #fff; transition: all 0.3s; }
        .btn-custom:hover { background: linear-gradient(135deg, #2563eb, #1e40af); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(59,130,246,0.3); }
        .form-control { padding: 0.75rem 1rem; border-radius: 10px; border: 1px solid #e2e8f0; }
        .form-control:focus { box-shadow: 0 0 0 4px rgba(59,130,246,0.15); border-color: #3b82f6; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <div class="brand-icon"><i class="fas fa-headset"></i></div>
            <h4 class="fw-bold mb-1">Welcome Back</h4>
            <p class="text-muted small mb-0">Sign in to your helpdesk portal</p>
        </div>
        <div class="p-4">
            <?php if($error): ?>
                <div class="alert alert-danger py-2 small rounded-3 mb-3"><i class="fas fa-exclamation-circle me-1"></i> <?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fas fa-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control border-start-0 ps-0" placeholder="admin@helpdesk.com" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4 small">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label class="form-check-label text-muted" for="remember">Remember me</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-custom w-100 mb-3">Sign In</button>
            </form>
            <div class="text-center small">
                <span class="text-muted">Don't have an account?</span> <a href="register.php" class="fw-semibold text-primary text-decoration-none">Create an account</a>
            </div>
        </div>
    </div>
</body>
</html>