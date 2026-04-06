<?php
session_start();
include 'db.php';

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    echo "All fields are required";
    exit;
}

$result = $conn->query("
    SELECT * FROM admins 
    WHERE username='$username'
");

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();

    if (password_verify($password, $admin['password'])) {
        $_SESSION['admin'] = $username;
        echo "success";
        exit;
    }
}

echo "Incorrect username or password";
