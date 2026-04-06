<?php
session_start();
include '../db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$msg = '';

if (isset($_POST['submit'])) {
    $type = $conn->real_escape_string($_POST['type']);
    $message = $conn->real_escape_string($_POST['message']);

    if (!empty($type) && !empty($message)) {
        $conn->query("
            INSERT INTO complaints (student_id, type, message)
            VALUES ($student_id, '$type', '$message')
        ");
        $msg = "Complaint submitted successfully.";
    }
}

$complaints = $conn->query("
    SELECT *
    FROM complaints
    WHERE student_id = $student_id
    ORDER BY created_at DESC
");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Complaints</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="main-content">
<h2>Submit a Complaint</h2>

<?php if ($msg): ?>
    <div class='message success auto-hide'><?= $msg ?></div>
<?php endif; ?>

<form method="POST" class="card" style="max-width:500px;">
<label>Complaint Type</label>
    <select name="type" required>
        <option value="">-- Select Type --</option>
        <option>Room Issue</option>
        <option>Food Issue</option>
        <option>Maintenance</option>
        <option>Cleanliness</option>
        <option>Noise</option>
        <option>Other</option>
    </select>

    <label>Description</label>
    <textarea name="message" rows="4" required></textarea>
    <br><br>
    <button type="submit" name="submit">Submit Complaint</button>
</form>

<hr style="margin:40px 0;">

<h2>My Complaints</h2>

<table class="table">
    <tr>
        <th>Type</th>
        <th>Message</th>
        <th>Status</th>
        <th>Submitted</th>
        <th>Resolved</th>
    </tr>

    <?php if ($complaints->num_rows > 0): ?>
        <?php while ($row = $complaints->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['type']) ?></td>
                <td><?= htmlspecialchars($row['message']) ?></td>
                <td>
                    <span class="badge <?= $row['status']=='resolved' ? 'badge-resolved' : 'badge-pending' ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </td>
                <td><?= $row['created_at'] ?></td>
                <td><?= $row['resolved_at'] ? $row['resolved_at'] : '-' ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="5" class="emmpty-row">No complaints submitted yet</td>
        </tr>
    <?php endif; ?>
</table>
</div>
</body>
</html>
