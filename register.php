<?php
require_once 'config/config.php';
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $error = "Email is already registered!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'Employee')");
        if ($stmt->execute([$name, $email, $password])) {
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Registration failed, please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Helpdesk System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%); font-family: 'Inter', sans-serif; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .register-card { border: none; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.08); background: #ffffff; overflow: hidden; width: 100%; max-width: 420px; }
        .register-header { background: #111827; color: #fff; padding: 2rem; text-align: center; }
        .brand-icon { background: linear-gradient(135deg, #3b82f6, #1d4ed8); width: 50px; height: 50px; display: inline-flex; align-items: center; justify-content: center; border-radius: 12px; color: #fff; font-size: 1.5rem; margin-bottom: 1rem; box-shadow: 0 4px 15px rgba(59,130,246,0.4); }
        .btn-custom { background: linear-gradient(135deg, #3b82f6, #1d4ed8); border: none; font-weight: 600; padding: 0.75rem; border-radius: 10px; color: #fff; transition: all 0.3s; }
        .btn-custom:hover { background: linear-gradient(135deg, #2563eb, #1e40af); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(59,130,246,0.3); }
        .form-control { padding: 0.75rem 1rem; border-radius: 10px; border: 1px solid #e2e8f0; }
        .form-control:focus { box-shadow: 0 0 0 4px rgba(59,130,246,0.15); border-color: #3b82f6; }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="register-header">
            <div class="brand-icon"><i class="fas fa-user-plus"></i></div>
            <h4 class="fw-bold mb-1">Create Account</h4>
            <p class="text-muted small mb-0">Join the support portal as an employee</p>
        </div>
        <div class="p-4">
            <?php if($error): ?>
                <div class="alert alert-danger py-2 small rounded-3 mb-3"><i class="fas fa-exclamation-circle me-1"></i> <?= $error ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success py-2 small rounded-3 mb-3"><i class="fas fa-check-circle me-1"></i> <?= $success ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fas fa-user text-muted"></i></span>
                        <input type="text" name="name" class="form-control border-start-0 ps-0" placeholder="John Doe" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fas fa-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control border-start-0 ps-0" placeholder="john@company.com" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-custom w-100 mb-3">Register Now</button>
            </form>
            <div class="text-center small">
                <span class="text-muted">Already have an account?</span> <a href="login.php" class="fw-semibold text-primary text-decoration-none">Sign In</a>
            </div>
        </div>
    </div>
</body>
</html>