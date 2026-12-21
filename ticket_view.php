<?php
require_once 'config/config.php';
if (!isset($_SESSION['user_id'])) { redirect('login.php'); }

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT tickets.*, users.name as user_name FROM tickets JOIN users ON tickets.user_id = users.id WHERE tickets.id = ?");
$stmt->execute([$id]);
$ticket = $stmt->fetch();

if (!$ticket) { redirect('tickets.php'); }

// Handle Status Update (Admin/Staff)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status']) && $_SESSION['role'] !== 'Employee') {
    $new_status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE tickets SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $id]);
    redirect("ticket_view.php?id=$id");
}

// Handle Comment / Reply Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
    $comment = trim($_POST['comment']);
    if ($comment) {
        $stmt = $pdo->prepare("INSERT INTO comments (ticket_id, user_id, comment) VALUES (?, ?, ?)");
        $stmt->execute([$id, $_SESSION['user_id'], $comment]);
        redirect("ticket_view.php?id=$id");
    }
}

// Fetch Comments
$stmt = $pdo->prepare("SELECT comments.*, users.name as user_name FROM comments JOIN users ON comments.user_id = users.id WHERE ticket_id = ? ORDER BY comments.created_at ASC");
$stmt->execute([$id]);
$comments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ticket #<?= $ticket['ticket_no'] ?> - Helpdesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .sidebar { min-height: 100vh; background: #111827; color: #9ca3af; }
        .sidebar a { color: #9ca3af; text-decoration: none; padding: 12px 18px; display: flex; align-items: center; border-radius: 10px; margin-bottom: 6px; }
        .sidebar a:hover { color: #fff; background: rgba(59, 130, 246, 0.12); }
        .card { border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar p-4 collapse">
            <h4 class="text-white fw-bold mb-4"><i class="fas fa-headset me-2"></i>Helpdesk</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="dashboard.php"><i class="fas fa-th-large me-3"></i> Dashboard</a></li>
                <li class="nav-item"><a href="tickets.php"><i class="fas fa-ticket-alt me-3"></i> Tickets</a></li>
                <li class="nav-item mt-5"><a href="logout.php" class="text-danger"><i class="fas fa-power-off me-3"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark">Ticket #<?= htmlspecialchars($ticket['ticket_no']) ?></h2>
                <a href="tickets.php" class="btn btn-outline-secondary btn-sm px-3 rounded-pill"><i class="fas fa-arrow-left me-1"></i> Back</a>
            </div>

            <div class="card bg-white p-4 mb-4">
                <div class="row mb-3">
                    <div class="col-md-8">
                        <h4 class="fw-bold text-primary mb-2"><?= htmlspecialchars($ticket['title']) ?></h4>
                        <p class="text-muted small mb-0">By <span class="fw-semibold text-dark"><?= htmlspecialchars($ticket['user_name']) ?></span> on <?= htmlspecialchars($ticket['created_at']) ?></p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <span class="badge bg-secondary px-3 py-2"><?= htmlspecialchars($ticket['priority']) ?></span>
                        <span class="badge bg-<?= $ticket['status'] == 'Open' ? 'warning text-dark' : 'success' ?> px-3 py-2"><?= htmlspecialchars($ticket['status']) ?></span>
                    </div>
                </div>
                <hr class="text-muted opacity-25">
                <p class="text-secondary bg-light p-3 rounded-3"><?= nl2br(htmlspecialchars($ticket['description'])) ?></p>

                <?php if(!empty($ticket['attachment'])): ?>
                    <div class="mt-3">
                        <a href="<?= htmlspecialchars($ticket['attachment']) ?>" target="_blank" class="btn btn-sm btn-outline-dark"><i class="fas fa-paperclip me-1"></i> View Attachment</a>
                    </div>
                <?php endif; ?>

                <?php if($_SESSION['role'] !== 'Employee'): ?>
                    <form method="POST" class="mt-4 pt-3 border-top d-flex gap-2 align-items-center">
                        <select name="status" class="form-select w-auto">
                            <option value="Open" <?= $ticket['status'] == 'Open' ? 'selected' : '' ?>>Open</option>
                            <option value="In Progress" <?= $ticket['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                            <option value="Resolved" <?= $ticket['status'] == 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                            <option value="Closed" <?= $ticket['status'] == 'Closed' ? 'selected' : '' ?>>Closed</option>
                        </select>
                        <button type="submit" name="update_status" class="btn btn-dark btn-sm px-4">Update Status</button>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Comments Section -->
            <div class="card bg-white p-4">
                <h5 class="fw-bold mb-3">Discussion / Replies</h5>
                <div class="mb-4">
                    <?php foreach($comments as $c): ?>
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between small text-muted mb-1">
                                <span class="fw-bold text-dark"><?= htmlspecialchars($c['user_name']) ?></span>
                                <span><?= htmlspecialchars($c['created_at']) ?></span>
                            </div>
                            <p class="mb-0 text-secondary"><?= nl2br(htmlspecialchars($c['comment'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <form method="POST">
                    <div class="mb-3"><textarea name="comment" class="form-control" rows="3" placeholder="Write a reply..." required></textarea></div>
                    <button type="submit" name="add_comment" class="btn btn-primary px-4">Post Reply</button>
                </form>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>