<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_name = $_POST['room_name'];
    $room_length = $_POST['room_length'];
    $room_breadth = $_POST['room_breadth'];

    // Calculate capacity
    $capacity = floor(($room_length * $room_breadth)/64);

    // Store in database
    $sql = "INSERT INTO rooms (room_name, room_length, room_breadth, capacity) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sddi", $room_name, $room_length, $room_breadth, $capacity);
    $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    header("Location: view_room.php");
    exit();
}
?>
