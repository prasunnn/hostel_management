<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="auth-container">
<form id="adminLoginForm">

    <div id="adminMsg" class="message error" style="display:none;"></div>

    <h2 class="register">Admin Login</h2><br>

    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password"><br><br>

    <button type="submit" class="btn btn-add">Login</button>

</form>
</div>

<script src="js/script.js"></script>
</body>
</html>
