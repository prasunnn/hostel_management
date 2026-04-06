<?php
session_start();
include '../db.php';

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$msg = "";
$msg_type = "";

if(isset($_POST['submit'])){
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $result = $conn->query("SELECT password FROM students WHERE id='$student_id'");
    $student = $result->fetch_assoc();

    if(!password_verify($current, $student['password'])){
        $msg = "Current password is incorrect!";
        $msg_type = "error";
    } elseif($new !== $confirm){
        $msg = "New passwords do not match!";
        $msg_type = "error";
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $conn->query("UPDATE students SET password='$hashed' WHERE id='$student_id'");
        $msg = "Password changed successfully!";
        $msg_type="success";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="main-content">
<h2>Change Password</h2>

<?php if ($msg != ""): ?>
    <div class="message <?= $msg_type ?>">
        <?= htmlspecialchars($msg) ?>
    </div>
<?php endif; ?>

<form method="POST" style="max-width:400px;">
    <input type="password" name="current_password" placeholder="Current Password" required>
    <input type="password" name="new_password" placeholder="New Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
    <button type="submit" name="submit" class="btn btn-add">Change Password</button>
</form>
</div>
</body>
</html>
