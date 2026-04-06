<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: browse_rooms.php");
    exit;
}

include 'db.php';

$result = $conn->query("
    SELECT rr.*, s.name, r.room_number
    FROM room_requests rr
    JOIN students s ON rr.student_id = s.id
    JOIN rooms r ON rr.room_id = r.id
    ORDER BY rr.request_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Room Requests</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<h2>Room Requests</h2>

<table>
<tr>
    <th>Student</th>
    <th>Room</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td>Room <?= $row['room_number'] ?></td>
    <td><?= ucfirst($row['status']) ?></td>
    <td>
        <?php if($row['status'] == 'pending'): ?>
            <a class="btn btn-edit"
               href="approve_room_request.php?id=<?= $row['id'] ?>">Approve</a>

            <a class="btn btn-delete"
               href="reject_room_request.php?id=<?= $row['id'] ?>">Reject</a>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
