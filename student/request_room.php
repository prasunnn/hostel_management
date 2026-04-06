<?php
session_start();
include '../db.php';

if (!isset($_SESSION['temp_student_id'])) {
    header("Location: register.php");
    exit;
}

if (!isset($_GET['room_id'])) {
    header("Location: ../browse_rooms.php");
    exit;
}

$student_id = (int) $_SESSION['temp_student_id'];
$room_id    = (int) $_GET['room_id'];

$latest_request = $conn->query("
    SELECT status 
    FROM room_requests 
    WHERE student_id = $student_id
    ORDER BY request_date DESC
    LIMIT 1
")->fetch_assoc();

if (!$latest_request) {
    $conn->query("
        INSERT INTO room_requests (student_id, room_id, status, request_date)
        VALUES ($student_id, $room_id, 'pending', NOW())
    ");
    $_SESSION['flash_success'] = "Room request sent. Please wait for approval.";

} elseif ($latest_request['status'] === 'rejected') {
    $conn->query("
        INSERT INTO room_requests (student_id, room_id, status, request_date)
        VALUES ($student_id, $room_id, 'pending', NOW())
    ");
    $_SESSION['flash_success'] = "You have requested a new room. Please wait for approval.";

} else {
    $_SESSION['flash_success'] = "You have already requested a room.";
}

header("Location: ../browse_rooms.php");
exit;
