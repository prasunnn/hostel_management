<?php
session_start();
include '../db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="auth-container">
    <form id="registerForm" class="auth-form">

        <div id="regMsg" class="message error" style="display:none;"></div>

        <h2 class="register">Student Registration</h2><br>

        <label>Full Name</label>
        <input type="text" name="name">

        <label>Email</label>
        <input type="email" name="email">

        <label>Phone Number</label>
        <input type="text" name="phone">

        <button type="submit" class="btn btn-add">
            Register
        </button>

        <br>
        <p class="auth-link">
            Already registered?
            <a href="login.php">Login here</a>
        </p>
    </form>
</div>

<script src="../js/script.js"></script>
</body>
</html>
