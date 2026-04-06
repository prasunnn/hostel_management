<?php
include '../db.php';
$id = $_GET['id'];
$student = $conn->query("SELECT * FROM students WHERE id='$id'")->fetch_assoc();
$rooms = $conn->query("SELECT * FROM rooms where capacity <> occupied");
$msg = '';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $new_room_id = $_POST['room_id'];

    if($student['room_id'] != $new_room_id){
        $conn->query("UPDATE rooms SET occupied = occupied - 1 WHERE id='".$student['room_id']."'");
        $conn->query("UPDATE rooms SET occupied = occupied + 1 WHERE id='$new_room_id'");
    }

    $conn->query("UPDATE students SET name='$name', email='$email', phone='$phone', room_id='$new_room_id' WHERE id='$id'");
    $msg = "Student record updated successfully.";

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="main-content">
<h2>Edit Student</h2>
<?php if ($msg): ?>
    <div class='message success auto-hide'><?= $msg ?></div>
<?php endif; ?>
<form method="POST">
    <label>Full Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
    <label>Email</label>
    <input type="email" name="email"value="<?= htmlspecialchars($student['email']) ?>" required>
    <label>Phone</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($student['phone']) ?>">
    <label>Room Number</label>
    <select name="room_id" required>
        <?php while($room = $rooms->fetch_assoc()){
            $selected = $room['id']==$student['room_id'] ? "selected" : "";
            echo "<option value='".$room['id']."' $selected>".$room['room_number']." (".$room['occupied']."/".$room['capacity'].")</option>";
        } ?>
    </select>
    <button type="submit" name="submit">Update Student</button>
</form>

<div class="back-button-container">
    <button type="button" class="btn btn-edit" onclick="window.location.href='view_students.php'">Back</button>
</div>
</div>
</body>
</html>
