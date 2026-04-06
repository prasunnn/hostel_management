<?php
include 'db.php';

$student_id = (int) $_GET['id'];

$conn->query("
    UPDATE students 
    SET 
        status = 'approved',
        approved = 1,
        approval_date = NOW()
    WHERE id = $student_id
");

header("Location: view_students.php");
exit;
