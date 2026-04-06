<?php
include '../db.php';
$id = $_GET['id'];
$room = $conn->query("SELECT * FROM rooms WHERE id='$id'")->fetch_assoc();
$msg = '';

if(isset($_POST['submit'])){
    $room_number = $_POST['room_number'];
    $capacity = $_POST['capacity'];
    $conn->query("UPDATE rooms SET room_number='$room_number', capacity='$capacity' WHERE id='$id'");
    $msg = "Room updated successfully.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Room</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="main-content">
<h2>Edit Room</h2>
<?php if ($msg): ?>
    <div class='message success auto-hide'><?= $msg ?></div>
<?php endif; ?>
<form method="POST">
    <label>Room Number</label>
    <input type="text" name="room_number" value="<?= htmlspecialchars($room['room_number']) ?>" required>
    <label>Capacity</label>
    <input type="number" name="capacity" value="<?= $room['capacity'] ?>" required>
    <button type="submit" name="submit">Update Room</button>
</form>

<div class="back-button-container">
    <button type="button" class="btn btn-edit" onclick="window.location.href='view_rooms.php'">Back</button>
</div>
</div>
</body>
</html>
