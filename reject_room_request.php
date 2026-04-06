<?php
session_start();
include 'db.php';

if (!isset($_GET['request_id'])) {
    header("Location: rooms/view_rooms.php");
    exit;
}

$request_id = (int) $_GET['request_id'];

$conn->query("
    UPDATE room_requests 
    SET status = 'rejected'
    WHERE id = $request_id
");

header("Location: rooms/view_rooms.php");
exit;
?>
