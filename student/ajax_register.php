<?php
session_start();
include '../db.php';

$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if ($name == '' || $email == '' || $phone == '') {
    echo "All fields are required";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email format";
    exit;
}

if (!preg_match('/^[0-9]{10}$/', $phone)) {
    echo "Phone number must be 10 digits";
    exit;
}

$check = $conn->query("SELECT id FROM students WHERE email='$email'");
if ($check->num_rows > 0) {
    echo "Email already registered";
    exit;
}

$hashed_password = password_hash($phone, PASSWORD_DEFAULT);

$conn->query("
INSERT INTO students (name,email,phone,password,status)
VALUES ('$name','$email','$phone','$hashed_password','pending')
");

$_SESSION['temp_student_id'] = $conn->insert_id;
$_SESSION['flash_success'] = "Registration successful! Please request a room.";
echo "success";
