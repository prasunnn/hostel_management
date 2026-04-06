<?php
include '../db.php';
$rooms = $conn->query("
    SELECT * FROM rooms 
    WHERE occupied < capacity
");

if(isset($_POST['submit'])){
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $room_id = (int) $_POST['room_id'];

    $hashedPassword = password_hash($phone, PASSWORD_DEFAULT);

    $conn->query("
        INSERT INTO students 
        (name, email, phone, password, status, room_id, check_in_date)
        VALUES 
        ('$name','$email','$phone','$hashedPassword','approved','$room_id',NOW())
    ");

    $conn->query("
        UPDATE rooms 
        SET occupied = occupied + 1 
        WHERE id = '$room_id'
    ");

    $msg = "Student added successfully!";
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="main-content">
<h2>Add Student</h2>
<?php if(isset($msg)) echo "<div class='message success auto-hide'>$msg</div>"; ?>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone">
    <select name="room_id" required>
    <option value="">Select Room</option>
    <?php while($r = $rooms->fetch_assoc()): ?>
        <option value="<?= $r['id'] ?>">
            Room <?= htmlspecialchars($r['room_number']) ?>
            (<?= $r['capacity'] - $r['occupied'] ?> available)
        </option>
    <?php endwhile; ?>
</select>

    <button type="submit" name="submit" class="btn btn-add">Add Student</button>
</form>
<div class="back-button-container">
    <button type="button" class="btn btn-edit" onclick="window.location.href='view_students.php'">Back</button>
</div>
</div>
</body>
</html>
