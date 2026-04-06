<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);

function isActive($page, $current_page){
    return ($page == $current_page) ? 'active' : '';
}
?>

<nav class="top-nav">
    <a href="dashboard.php" class="<?= isActive('dashboard.php', $current_page) ?>">Profile</a>
    <a href="complaint.php" class="<?= isActive('complaint.php', $current_page) ?>">Complaints</a>
    <a href="payment_history.php" class="<?= isActive('payment_history.php', $current_page) ?>">Payments</a>
    <a href="change_password.php" class="<?= isActive('change_password.php', $current_page) ?>">Change Password</a>
    <a href="logout.php" class="logout">Logout</a>
</nav>
<script src="../js/script.js"></script>
