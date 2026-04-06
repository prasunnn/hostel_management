<?php
include '../db.php';
$students = $conn->query("SELECT * FROM students");
$msg = '';

if (isset($_POST['submit'])) {
    $student_id = $_POST['student_id'];
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $remark = $_POST['remark'];

    if ($payment_date > date('Y-m-d')) {
        $msg = "Future payment dates are not allowed.";
    } else {
        $conn->query("
            INSERT INTO payments (student_id, amount, payment_date, remark)
            VALUES ($student_id, '$amount', '$payment_date', '$remark')
        ");
        $msg = "Payment record added successfully.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Payment</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="main-content">
<h2>Add Payment</h2>

<?php if ($msg): ?>
    <div class='message <?= strpos($msg,'not allowed')!==false?'error':'success' ?> auto-hide'>
        <?= $msg ?>
    </div>
<?php endif; ?>

<form method="POST">
    <label>Student</label>
    <select name="student_id" required>
        <?php while($s = $students->fetch_assoc()){ ?>
            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
        <?php } ?>
    </select>

    <label>Amount Paid</label>
    <input type="number" name="amount" step="0.01" required>

    <label>Payment Date</label>
    <input type="date" name="payment_date"
           max="<?= date('Y-m-d') ?>" required>

    <label>Remark (optional)</label>
    <input type="text" name="remark" placeholder="Hostel fee / Advance / Fine">

    <button type="submit" name="submit" class="btn btn-add">Add Payment</button>
</form>

<div class="back-button-container">
    <button type="button" class="btn btn-edit"
        onclick="window.location.href='view_payments.php'">Back</button>
</div>
</div>
</body>
</html>
