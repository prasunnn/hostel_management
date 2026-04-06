<?php
session_start();
include 'db.php';

$request_id = (int) $_GET['request_id'];

$q = $conn->query("
    SELECT student_id, room_id 
    FROM room_requests 
    WHERE id = $request_id AND status = 'pending'
");

if ($q->num_rows === 0) {
    header("Location: rooms/view_rooms.php");
    exit;
}

$data = $q->fetch_assoc();
$student_id = $data['student_id'];
$room_id    = $data['room_id'];

$conn->query("
    UPDATE room_requests 
    SET status='approved', approved_date = NOW()
    WHERE id = $request_id
");

$conn->query("
    UPDATE students
    SET 
        status='approved',
        approved=1,
        approval_date = NOW(),
        room_id = $room_id
    WHERE id = $student_id
");

$conn->query("
    UPDATE rooms
    SET occupied = occupied + 1
    WHERE id = $room_id
");

$_SESSION['booking_approved'][$student_id] = "Your room request has been approved.";

header("Location: rooms/view_rooms.php");
exit;
