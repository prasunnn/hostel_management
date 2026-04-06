<?php
include '../db.php';

$pending_students = $conn->query("
    SELECT DISTINCT s.*
    FROM students s
    JOIN room_requests rr ON rr.student_id = s.id
    WHERE rr.status = 'pending'
");


$result = $conn->query("
    SELECT students.*, rooms.room_number 
    FROM students 
    LEFT JOIN rooms ON students.room_id = rooms.id
    WHERE students.status = 'approved'
");

?>


<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../navbar.php'; ?>
<div class="main-content">
<h2>Pending Students</h2>

<table>
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Status</th>
</tr>

<?php if ($pending_students->num_rows > 0): ?>
    <?php while($ps = $pending_students->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($ps['name']) ?></td>
        <td><?= htmlspecialchars($ps['email']) ?></td>
        <td><span class="badge pending">Pending</span></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="3" class="empty-row">No pending students</td>
    </tr>
<?php endif; ?>
</table>

<h2>All Students</h2>
<div class="action-buttons">
    <a class="btn btn-add" href="add_student.php">Add Student</a>
</div>

<table>
<tr>
    <th>Name</th><th>Email</th><th>Phone</th><th>Room</th><th>Check-in Date</th><th>Actions</th>
</tr>
    <?php if ($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['phone']) ?></td>
        <td><?= $row['room_number'] ?? '-' ?></td>
        <td><?= $row['check_in_date'] ?></td>
        <td>
            <a class="btn btn-edit" href="edit_student.php?id=<?= $row['id'] ?>">Edit</a>
            <a class="btn btn-delete" href="delete_student.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="6" class="empty-row">
            No students found
        </td>
    </tr>
<?php endif; ?>

</table>
</div>
</body>
</html>
