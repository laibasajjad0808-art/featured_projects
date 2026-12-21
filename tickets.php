<?php
require_once 'config/config.php';
if (!isset($_SESSION['user_id'])) { redirect('login.php'); }

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$success = $error = '';

// Handle New Ticket Creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_ticket'])) {
    $title = trim($_POST['title']);
    $category = $_POST['category'];
    $priority = $_POST['priority'];
    $description = trim($_POST['description']);
    $ticket_no = 'TKT-' . strtoupper(substr(uniqid(), -6));
    
    $attachment_path = null;
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
        $filename = time() . '_' . basename($_FILES['attachment']['name']);
        $attachment_path = $upload_dir . $filename;
        move_uploaded_file($_FILES['attachment']['tmp_name'], $attachment_path);
    }

    $stmt = $pdo->prepare("INSERT INTO tickets (ticket_no, user_id, title, category, priority, description, attachment) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$ticket_no, $user_id, $title, $category, $priority, $description, $attachment_path])) {
        $success = "Ticket created successfully!";
    } else {
        $error = "Failed to create ticket.";
    }
}

// Search and Filter Handling
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';
$priority_filter = $_GET['priority'] ?? '';

$query = "SELECT tickets.*, users.name as user_name FROM tickets JOIN users ON tickets.user_id = users.id WHERE 1=1";
$params = [];

if ($role !== 'Admin') {
    $query .= " AND tickets.user_id = ?";
    $params[] = $user_id;
}

if ($search) {
    $query .= " AND (tickets.title LIKE ? OR tickets.ticket_no LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($status_filter) {
    $query .= " AND tickets.status = ?";
    $params[] = $status_filter;
}

if ($priority_filter) {
    $query .= " AND tickets.priority = ?";
    $params[] = $priority_filter;
}

$query .= " ORDER BY tickets.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$tickets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tickets - Helpdesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .sidebar { min-height: 100vh; background: #111827; color: #9ca3af; }
        .sidebar a { color: #9ca3af; text-decoration: none; padding: 12px 18px; display: flex; align-items: center; border-radius: 10px; margin-bottom: 6px; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background: rgba(59, 130, 246, 0.12); }
        .sidebar a.active { color: #60a5fa; }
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
                <li class="nav-item"><a href="tickets.php" class="active"><i class="fas fa-ticket-alt me-3"></i> Tickets</a></li>
                <li class="nav-item mt-5"><a href="logout.php" class="text-danger"><i class="fas fa-power-off me-3"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark">Ticket Management</h2>
                <button class="btn btn-primary px-4 py-2 rounded-pill fw-semibold" data-bs-toggle="modal" data-bs-target="#newTicketModal"><i class="fas fa-plus me-2"></i>New Ticket</button>
            </div>

            <?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

            <!-- Search & Filters -->
            <div class="card bg-white p-3 mb-4">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Search ticket # or title..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="Open" <?= $status_filter == 'Open' ? 'selected' : '' ?>>Open</option>
                            <option value="In Progress" <?= $status_filter == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                            <option value="Resolved" <?= $status_filter == 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                            <option value="Closed" <?= $status_filter == 'Closed' ? 'selected' : '' ?>>Closed</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="priority" class="form-select">
                            <option value="">All Priority</option>
                            <option value="Low" <?= $priority_filter == 'Low' ? 'selected' : '' ?>>Low</option>
                            <option value="Medium" <?= $priority_filter == 'Medium' ? 'selected' : '' ?>>Medium</option>
                            <option value="High" <?= $priority_filter == 'High' ? 'selected' : '' ?>>High</option>
                            <option value="Critical" <?= $priority_filter == 'Critical' ? 'selected' : '' ?>>Critical</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-dark w-100"><i class="fas fa-filter me-1"></i> Filter</button>
                    </div>
                </form>
            </div>

            <!-- Tickets Table -->
            <div class="card bg-white p-4">
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Ticket #</th>
                                <th>Author</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($tickets) > 0): ?>
                                <?php foreach($tickets as $t): ?>
                                <tr>
                                    <td class="fw-bold text-primary"><?= htmlspecialchars($t['ticket_no']) ?></td>
                                    <td><?= htmlspecialchars($t['user_name']) ?></td>
                                    <td><?= htmlspecialchars($t['title']) ?></td>
                                    <td><?= htmlspecialchars($t['category']) ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($t['priority']) ?></span></td>
                                    <td><span class="badge bg-<?= $t['status'] == 'Open' ? 'warning text-dark' : ($t['status'] == 'Resolved' ? 'success' : 'info') ?>"><?= htmlspecialchars($t['status']) ?></span></td>
                                    <td><a href="ticket_view.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary px-3 rounded-pill">View</a></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center py-4 text-muted">No tickets found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- New Ticket Modal -->
<div class="modal fade" id="newTicketModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold">Create New Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><input type="text" name="title" class="form-control" placeholder="Ticket Subject / Title" required></div>
                    <div class="mb-3">
                        <select name="category" class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="Technical Support">Technical Support</option>
                            <option value="Billing">Billing Issue</option>
                            <option value="HR Inquiry">HR Inquiry</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <select name="priority" class="form-select" required>
                            <option value="Low">Low Priority</option>
                            <option value="Medium" selected>Medium Priority</option>
                            <option value="High">High Priority</option>
                            <option value="Critical">Critical Priority</option>
                        </select>
                    </div>
                    <div class="mb-3"><textarea name="description" class="form-control" rows="4" placeholder="Describe your issue..." required></textarea></div>
                    <div class="mb-3"><label class="form-label small text-muted">Attach File / Image</label><input type="file" name="attachment" class="form-control"></div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" name="create_ticket" class="btn btn-primary w-100 py-2">Submit Ticket</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>