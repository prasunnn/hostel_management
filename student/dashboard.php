<?php
session_start();
include '../db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$student_id = (int) $_SESSION['student_id'];

$student = $conn->query("
    SELECT * FROM students WHERE id = '$student_id'
")->fetch_assoc();

if (!$student) {
    session_destroy();
    header("Location: login.php");
    exit;
}

if ($student['status'] !== 'approved') {
    echo "<div class='message error'>
        Your room request is pending approval.
    </div>";
    exit;
}

$room = null;
if (!empty($student['room_id'])) {
    $room = $conn->query("
        SELECT * FROM rooms WHERE id = " . (int)$student['room_id']
    )->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="main-content">
<h2>Welcome, <?= htmlspecialchars($student['name']) ?></h2>

<?php if ($room): ?>
    <div class="card blue" style="max-width:400px; margin-top:20px;">
        <h3>Assigned Room</h3>
        <p>Room Number: <strong><?= htmlspecialchars($room['room_number']) ?></strong></p>
        <p>Capacity: <?= $room['capacity'] ?></p>
        <p>Occupied: <?= $room['occupied'] ?></p>
    </div>
<?php else: ?>
    <div class="card orange" style="max-width:400px; margin-top:20px;">
        <h3>No Room Assigned</h3>
        <p>Please contact the hostel administration.</p>
    </div>
<?php endif; ?>
</div>
</body>
</html>
