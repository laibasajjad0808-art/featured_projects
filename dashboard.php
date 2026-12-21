<?php
require_once 'config/config.php';
if (!isset($_SESSION['user_id'])) { redirect('login.php'); }

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// Statistics & Metrics based on User Role
if ($role === 'Admin') {
    $total_tickets = $pdo->query("SELECT COUNT(*) FROM tickets")->fetchColumn();
    $open_tickets = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'Open'")->fetchColumn();
    $in_progress = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'In Progress'")->fetchColumn();
    $resolved_tickets = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'Resolved'")->fetchColumn();
} elseif ($role === 'Staff') {
    // Staff Dashboard: Tickets assigned to this staff or general overview
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE assigned_to = ? OR assigned_to IS NULL");
    $stmt->execute([$user_id]);
    $total_tickets = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE (assigned_to = ? OR assigned_to IS NULL) AND status = 'Open'");
    $stmt->execute([$user_id]);
    $open_tickets = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE assigned_to = ? AND status = 'Resolved'");
    $stmt->execute([$user_id]);
    $resolved_tickets = $stmt->fetchColumn();
} else {
    // Employee Dashboard
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_tickets = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE user_id = ? AND status = 'Open'");
    $stmt->execute([$user_id]);
    $open_tickets = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE user_id = ? AND status = 'Resolved'");
    $stmt->execute([$user_id]);
    $resolved_tickets = $stmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $role ?> Dashboard - Helpdesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-bg: #111827; --primary-accent: #3b82f6; --bg-canvas: #f8fafc; }
        body { background-color: var(--bg-canvas); font-family: 'Inter', sans-serif; }
        .sidebar { min-height: 100vh; background: var(--sidebar-bg); color: #9ca3af; }
        .brand-icon { background: linear-gradient(135deg, #3b82f6, #1d4ed8); width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; color: #fff; }
        .sidebar a { color: #9ca3af; text-decoration: none; padding: 12px 18px; display: flex; align-items: center; border-radius: 10px; margin-bottom: 6px; font-weight: 500; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background: rgba(59, 130, 246, 0.12); }
        .sidebar a.active { color: #60a5fa; }
        .stat-card { background: #fff; border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; padding: 1.75rem; box-shadow: 0 10px 30px rgba(0,0,0,0.02); transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-3px); }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar p-4 collapse">
            <div class="d-flex align-items-center gap-3 mb-5 pb-3 border-bottom border-secondary border-opacity-10">
                <div class="brand-icon"><i class="fas fa-headset"></i></div>
                <span class="text-white fw-bold fs-5">Helpdesk</span>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="dashboard.php" class="active"><i class="fas fa-th-large me-3"></i> Dashboard</a></li>
                <li class="nav-item"><a href="tickets.php"><i class="fas fa-ticket-alt me-3"></i> Tickets</a></li>
                <li class="nav-item mt-5"><a href="logout.php" class="text-danger"><i class="fas fa-power-off me-3"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Workspace -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <!-- Welcome Header -->
            <div class="bg-white border rounded-4 p-4 mb-4 shadow-sm d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Welcome back, <?= htmlspecialchars($_SESSION['name']) ?> 👋</h2>
                    <p class="text-muted small mb-0">Here is your <?= strtolower($role) ?> control panel and system summary.</p>
                </div>
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold">
                    <i class="fas fa-shield-alt me-1"></i> <?= htmlspecialchars($role) ?> Portal
                </span>
            </div>

            <!-- Statistics Grid -->
            <div class="row g-4 mb-4">
                <div class="col-xl-4 col-md-6">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-uppercase text-muted fw-bold small">Total System Tickets</span>
                                <h2 class="fw-bold text-dark mt-2 mb-0"><?= $total_tickets ?></h2>
                            </div>
                            <div class="fs-2 text-primary opacity-50"><i class="fas fa-ticket-alt"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-uppercase text-muted fw-bold small">Open / Pending</span>
                                <h2 class="fw-bold text-warning mt-2 mb-0"><?= $open_tickets ?></h2>
                            </div>
                            <div class="fs-2 text-warning opacity-50"><i class="fas fa-clock"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-uppercase text-muted fw-bold small">Resolved Tickets</span>
                                <h2 class="fw-bold text-success mt-2 mb-0"><?= isset($resolved_tickets) ? $resolved_tickets : 0 ?></h2>
                            </div>
                            <div class="fs-2 text-success opacity-50"><i class="fas fa-check-circle"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Navigation Action -->
            <div class="bg-white border rounded-4 p-4 shadow-sm">
                <h5 class="fw-bold mb-2">Quick Management</h5>
                <p class="text-muted small mb-3">Jump into the ticket queue to review complaints, update progress, or reply to users.</p>
                <a href="tickets.php" class="btn btn-primary px-4 py-2 fw-semibold"><i class="fas fa-list me-2"></i>View All Tickets Console</a>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>