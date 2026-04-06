<?php
include '../db.php';
$pending = $conn->query("
    SELECT 
        rr.id AS request_id,
        s.id AS student_id,
        s.name,
        s.email,
        r.room_number,
        r.id AS room_id
    FROM room_requests rr
    JOIN students s ON rr.student_id = s.id
    JOIN rooms r ON rr.room_id = r.id
    WHERE rr.status = 'pending'
    ORDER BY rr.request_date DESC
");
$result = $conn->query("SELECT * FROM rooms");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rooms</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../navbar.php'; ?>
<div class="main-content">
<h2 style="color: white;">Pending Room Requests</h2>

<table>
<tr>
    <th>Student</th>
    <th>Email</th>
    <th>Room</th>
    <th>Action</th>
</tr>
<?php if ($pending->num_rows > 0): ?>
    <?php while($p = $pending->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td><?= htmlspecialchars($p['email']) ?></td>
        <td><?= htmlspecialchars($p['room_number']) ?></td>
        <td>
            <a class="btn btn-add"
            href="../approve_room_request.php?request_id=<?= $p['request_id'] ?>"
            onclick="return confirm('Approve this request?')">
            Approve
            </a>

            <a class="btn btn-delete"
            href="../reject_room_request.php?request_id=<?= $p['request_id'] ?>"
            onclick="return confirm('Reject this request?')">
            Reject
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="4" class="empty-row">
            No pending room requests
        </td>
    </tr>
<?php endif; ?>
</table>

<h2>All Rooms</h2>
<div class="action-buttons">
    <a class="btn btn-add" href="add_room.php">Add Room</a>
</div>
<table>
<tr>
    <!-- <th>ID</th> -->
    <th>Room Number</th><th>Capacity</th><th>Occupied</th><th>Actions</th>
</tr>
<?php if ($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['room_number']) ?></td>
        <td><?= $row['capacity'] ?></td>
        <td><?= $row['occupied'] ?></td>
        <td>
            <a class="btn btn-edit" href="edit_room.php?id=<?= $row['id'] ?>">Edit</a>
            <a class="btn btn-delete" href="delete_room.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="4" class="empty-row">
            No rooms found
        </td>
    </tr>
<?php endif; ?>

</table>
</div>
</body>
</html>
