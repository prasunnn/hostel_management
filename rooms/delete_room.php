<?php
include '../db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT COUNT(*) AS count FROM students WHERE room_id='$id'");
$row = $result->fetch_assoc();

if ($row['count'] > 0) {
    echo "<script>alert('Cannot delete room. It is currently occupied by students.'); window.location='view_rooms.php';</script>";
    exit;
} else {
    $conn->query("DELETE FROM rooms WHERE id='$id'");
    header("Location: view_rooms.php");
    exit;
}
?>
