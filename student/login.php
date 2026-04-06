<?php
session_start();
include '../db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="auth-container">
<form id="loginForm">
    <div id="loginMsg" class="message error" style="display:none;"></div>

    <h2 class="register">Login</h2><br>
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password"><br><br>
    <button type="submit" name="login" class="btn btn-add">
        Login
    </button>
    <p class="auth-link">
        <a href="../admin_login.php">Login as admin?</a>
    </p>
</form>
</div>
    <script src="../js/script.js"></script>

</body>
</html>
