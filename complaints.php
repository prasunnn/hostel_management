<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: browse_rooms.php");
    exit;
}

if (isset($_POST['complaint_id'], $_POST['status'])) {
    $id = (int) $_POST['complaint_id'];
    $status = ($_POST['status'] === 'resolved') ? 'resolved' : 'pending';

    if ($status === 'resolved') {
        $conn->query("
            UPDATE complaints 
            SET status='resolved', resolved_at = NOW()
            WHERE id = $id
        ");
    } else {
        $conn->query("
            UPDATE complaints 
            SET status='pending', resolved_at = NULL
            WHERE id = $id
        ");
    }

    header("Location: complaints.php");
    exit;
}



$where = '';
if (isset($_GET['status']) && in_array($_GET['status'], ['pending','resolved'])) {
    $status = $_GET['status'];
    $where = "WHERE c.status = '$status'";
}

$complaints = $conn->query("
    SELECT c.*, s.name AS student_name
    FROM complaints c
    JOIN students s ON c.student_id = s.id
    $where
    ORDER BY c.created_at DESC
");


if (!$complaints) {
    die("Query failed: " . $conn->error);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Complaints</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="main-content">
<h2>Student Complaints</h2>
<form method="get" class="filter-form" style="margin-left: 60px;">
    <select name="status" onchange="this.form.submit()" class="filter-select">
        <option value="">All Complaints</option>
        <option value="pending" <?= ($_GET['status'] ?? '')=='pending' ? 'selected' : '' ?>>Pending</option>
        <option value="resolved" <?= ($_GET['status'] ?? '')=='resolved' ? 'selected' : '' ?>>Resolved</option>
    </select>
</form>

<table class="table">
    <tr>
        <th>Student</th>
        <th>Type</th>
        <th>Message</th>
        <th>Status</th>
        <th>Submitted</th>
        <th>Resolved</th>
    </tr>

    <?php if ($complaints->num_rows > 0): ?>
        <?php while ($row = $complaints->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['student_name']) ?></td>
                <td><?= htmlspecialchars($row['type']) ?></td>
                <td><?= htmlspecialchars($row['message']) ?></td>
                <td>
                    <form method="post" class="inline-form">
                        <input type="hidden" name="complaint_id" value="<?= $row['id'] ?>">
                        <select name="status" onchange="this.form.submit()">
                            <option value="pending" <?= $row['status']=='pending'?'selected':'' ?>>Pending</option>
                            <option value="resolved" <?= $row['status']=='resolved'?'selected':'' ?>>Resolved</option>
                        </select>
                    </form>
                </td>
                <td><?= $row['created_at'] ?></td>
                <td>
                    <?= $row['resolved_at'] ? $row['resolved_at'] : '-' ?>
                </td>

            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" class="empty-row">No complaints found</td>
        </tr>
    <?php endif; ?>
</table>
</div>
</body>
</html>
