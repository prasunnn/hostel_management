<?php
include '../db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM payments WHERE id='$id'");
header("Location: view_payments.php");
exit;
?>
