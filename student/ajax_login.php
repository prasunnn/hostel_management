<?php
session_start();
include '../db.php';

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email format";
    exit;
}

$result = $conn->query("
    SELECT * FROM students
    WHERE email='$email'
    AND status='approved'
");

if ($result->num_rows == 1) {
    $student = $result->fetch_assoc();

    if (password_verify($password, $student['password'])) {
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['name'];
        echo "success";
        exit;
    }
}

echo "Invalid credentials or not approved";
