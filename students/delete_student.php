<?php
include '../db.php';

if (!isset($_GET['id'])) {
    header("Location: view_students.php");
    exit;
}

$student_id = (int) $_GET['id'];

$student = $conn->query("
    SELECT room_id, status 
    FROM students 
    WHERE id = $student_id
")->fetch_assoc();

if (!$student) {
    header("Location: view_students.php");
    exit;
}

if ($student['status'] === 'approved' && !empty($student['room_id'])) {
    $conn->query("
        UPDATE rooms 
        SET occupied = GREATEST(occupied - 1, 0) 
        WHERE id = {$student['room_id']}
    ");
}

$conn->query("DELETE FROM students WHERE id = $student_id");

header("Location: view_students.php");
exit;
