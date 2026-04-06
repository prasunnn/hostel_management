<?php
include '../db.php';

if(isset($_POST['submit'])){
    $room_number = $_POST['room_number'];
    $capacity = $_POST['capacity'];
    $conn->query("INSERT INTO rooms (room_number, capacity, occupied) VALUES ('$room_number','$capacity',0)");
    $msg = "Room added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Room</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="main-content">
        <h2>Add Room</h2>
        <?php if(isset($msg)) echo "<div class='message success auto-hide'>$msg</div>"; ?>

        <form method="POST">
            <input type="text" name="room_number" placeholder="Room Number" required>
            <input type="number" name="capacity" placeholder="Capacity" required>
            <button type="submit" name="submit" class="btn btn-add">Add Room</button>
        </form>
        <div class="back-button-container">
            <button type="button" class="btn btn-edit" onclick="window.location.href='view_rooms.php'">Back</button>
        </div>
    </div>
</body>
</html>
