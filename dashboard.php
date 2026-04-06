<?php
session_start();
if(!isset($_SESSION['admin'])){header("Location: student/browse_rooms.php"); 
    exit; }
include 'db.php';

$total_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$total_rooms = $conn->query("SELECT COUNT(*) as count FROM rooms")->fetch_assoc()['count'];
$vacant_rooms = $conn->query("SELECT COUNT(*) as count FROM rooms WHERE occupied < capacity")->fetch_assoc()['count'];
$total_payments = $conn->query("SELECT SUM(amount) as total FROM payments")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="main-content">
    <h1>Welcome, <?= htmlspecialchars($_SESSION['admin']) ?></h1>
    <div class="stats">
        <div class="card blue">
            <h3>Total Students</h3>
            <p><?= $total_students ?></p>
        </div>
        <div class="card green">
            <h3>Total Rooms</h3>
            <p><?= $total_rooms ?></p>
        </div>
        <div class="card orange">
            <h3>Vacant Rooms</h3>
            <p><?= $vacant_rooms ?></p>
        </div>
        <div class="card teal">
            <h3>Total Payments</h3>
            <p>Rs.<?= number_format($total_payments,2) ?></p>
        </div>
    </div>
</div>
</body>
</html>
