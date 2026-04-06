<?php
include '../db.php';
$result = $conn->query("SELECT payments.*, students.name 
FROM payments 
JOIN students ON payments.student_id = students.id
ORDER BY payment_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payments</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../navbar.php'; ?>
<div class="main-content">
<h2>All Payments</h2>
<div class="action-buttons">
    <a class="btn btn-add" href="add_payment.php">Add Payment</a>
</div>
<table>
<tr>
    <!-- <th>ID</th> -->
    <th>Student</th><th>Amount</th><th>Date</th><th>Actions</th><th>Remark</th>
</tr>
<?php if ($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= $row['amount'] ?></td>
        <td><?= $row['payment_date'] ?></td>
        <td>
            <a class="btn btn-edit" href="edit_payment.php?id=<?= $row['id'] ?>">Edit</a>
            <a class="btn btn-delete" href="delete_payment.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
        <td><?= htmlspecialchars($row['remark']) ?></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="5" class="empty-row">
            No payments found
        </td>
    </tr>
<?php endif; ?>

</table>
</div>
</body>
</html>
