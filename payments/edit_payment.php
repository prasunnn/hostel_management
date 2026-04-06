<?php
include '../db.php';
$id = $_GET['id'];

$payment = $conn->query("SELECT * FROM payments WHERE id = $id")->fetch_assoc();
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
            UPDATE payments 
            SET student_id=$student_id,
                amount='$amount',
                payment_date='$payment_date',
                remark='$remark'
            WHERE id=$id
        ");
        $msg = "Payment record updated successfully.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Payment</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="main-content">
<h2>Edit Payment</h2>

<?php if ($msg): ?>
    <div class='message <?= strpos($msg,'not allowed')!==false?'error':'success' ?> auto-hide'>
        <?= $msg ?>
    </div>
<?php endif; ?>

<form method="POST">
    <label>Student</label>
    <select name="student_id" required>
        <?php while($s = $students->fetch_assoc()){ ?>
            <option value="<?= $s['id'] ?>" <?= $s['id']==$payment['student_id']?'selected':'' ?>>
                <?= htmlspecialchars($s['name']) ?>
            </option>
        <?php } ?>
    </select>

    <label>Amount Paid</label>
    <input type="number" name="amount" step="0.01"
           value="<?= $payment['amount'] ?>" required>

    <label>Payment Date</label>
    <input type="date" name="payment_date"
           value="<?= date('Y-m-d', strtotime($payment['payment_date'])) ?>"
           max="<?= date('Y-m-d') ?>" required>

    <label>Remark</label>
    <input type="text" name="remark"
           value="<?= htmlspecialchars($payment['remark']) ?>">

    <button type="submit" name="submit" class="btn btn-add">Update Payment</button>
</form>

<div class="back-button-container">
    <button type="button" class="btn btn-edit"
        onclick="window.location.href='view_payments.php'">Back</button>
</div>
</div>
</body>
</html>
