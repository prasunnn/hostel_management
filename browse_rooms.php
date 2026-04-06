<?php
session_start();
include 'db.php';

$student_id = $_SESSION['temp_student_id'] ?? null;

$approval_flash = null;
$flash_success = $_SESSION['flash_success'] ?? null;
$last_request_status = null;

if ($student_id && !empty($_SESSION['booking_approved'][$student_id])) {
    $approval_flash = $_SESSION['booking_approved'][$student_id];
    unset($_SESSION['booking_approved'][$student_id]); 
}

if ($student_id) {
    $q = $conn->query("
        SELECT status
        FROM room_requests
        WHERE student_id = $student_id
        ORDER BY request_date DESC
        LIMIT 1
    ");

    if ($q && $q->num_rows > 0) {
        $last_request_status = $q->fetch_assoc()['status'];
    }
}

$rooms = $conn->query("
    SELECT * 
    FROM rooms
    WHERE occupied < capacity
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Browse Rooms</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'public_navbar.php'; ?>

<div class="page-container">

    <?php if ($flash_success): ?>
        <div class="message success auto-hide">
            <?= htmlspecialchars($flash_success) ?>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
        <?php $last_request_status = null; ?>
    <?php endif; ?>

    <?php if ($approval_flash && !$flash_success): ?>
        <div class="message success auto-hide">
            <?= htmlspecialchars($approval_flash) ?>
        </div>
        <?php $last_request_status = null;  ?>
    <?php endif; ?>

    <?php if ($last_request_status === 'rejected'): ?>
        <div class="message error auto-hide">
            Your room request was rejected. Please request another room.
        </div>
    <?php endif; ?>


    <h2 style="text-align:center; margin-bottom:30px; color:white;">Available Rooms</h2>

    <div class="room-grid">
        <?php if ($rooms && $rooms->num_rows > 0): ?>
            <?php while($r = $rooms->fetch_assoc()): ?>
                <div class="room-card">
                    <h3>Room <?= htmlspecialchars($r['room_number']) ?></h3>
                    <div class="room-meta">
                        Capacity: <?= $r['capacity'] ?><br>
                        Available: <?= $r['capacity'] - $r['occupied'] ?>
                    </div>
                    <?php if ($student_id): ?>
                        <a href="student/request_room.php?room_id=<?= $r['id'] ?>" class="btn btn-add">
                            Request This Room
                        </a>
                    <?php else: ?>
                        <a href="student/register.php" class="btn btn-add">
                            Request This Room
                        </a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="
                grid-column: 1 / -1;
                text-align: center;
                color: #e5e7eb;
                font-size: 18px;
                padding: 40px;
            ">
                No rooms are available at the moment.<br>
                Please check back later.
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
setTimeout(function () {
    document.querySelectorAll('.auto-hide').forEach(function (msg) {
        msg.style.transition = "opacity 0.6s ease";
        msg.style.opacity = "0";
        setTimeout(() => msg.remove(), 600);
    });
}, 3000);
</script>

</body>
</html>
