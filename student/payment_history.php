<?php
session_start();
include '../db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

$payments = $conn->query("
    SELECT amount, payment_date, remark
    FROM payments
    WHERE student_id = $student_id
    ORDER BY payment_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Payments</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="main-content">
<h2>My Payment History</h2>

<table>
<tr>
    <th>Amount</th>
    <th>Date</th>
    <th>Remark</th>
</tr>

<?php if ($payments->num_rows > 0): ?>
    <?php while ($p = $payments->fetch_assoc()): ?>
    <tr>
        <td><?= $p['amount'] ?></td>
        <td><?= $p['payment_date'] ?></td>
        <td><?= htmlspecialchars($p['remark']) ?></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="3" class="empty-row">No payments recorded</td>
</tr>
<?php endif; ?>
</table>
</div>
</body>
</html>
