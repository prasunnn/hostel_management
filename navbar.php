<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['admin'])){
    header("Location: ../index.php");
    exit;
}

$current_folder = basename(dirname($_SERVER['PHP_SELF']));
$current_page = basename($_SERVER['PHP_SELF']);

if($current_folder == 'students' || $current_folder == 'rooms' || $current_folder == 'payments'){
    $dash = '../dashboard.php';
    $students = '../students/view_students.php';
    $rooms = '../rooms/view_rooms.php';
    $payments = '../payments/view_payments.php';
    $complaints_link = '../complaints.php';
    $logout = '../logout.php';
} else {
    $dash = 'dashboard.php';
    $students = 'students/view_students.php';
    $rooms = 'rooms/view_rooms.php';
    $payments = 'payments/view_payments.php';
    $complaints_link = 'complaints.php';
    $logout = 'logout.php';
}

function isActive($page, $current_page){
    return ($page == $current_page) ? 'active' : '';
}
?>

<nav class="top-nav">
    <a href="<?= $dash ?>" class="<?= isActive('dashboard.php', $current_page) ?>">Dashboard</a>
    <a href="<?= $students ?>" class="<?= isActive('view_students.php', $current_page) ?>">Students</a>
    <a href="<?= $rooms ?>" class="<?= isActive('view_rooms.php', $current_page) ?>">Rooms</a>
    <a href="<?= $payments ?>" class="<?= isActive('view_payments.php', $current_page) ?>">Payments</a>
    <a href="<?= $complaints_link ?>" class="<?= isActive('complaints.php', $current_page) ?>">Complaints</a>
    <a href="<?= $logout ?>" class="logout">Logout</a>
</nav>
<script src="js/script.js"></script>
