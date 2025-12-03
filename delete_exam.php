<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];

    // Database connection (update with your credentials)
    $servername = "localhost";
    $username = "root";
    $password = "srithika05";
    $dbname = "course_db";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "DELETE FROM exams WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<p>Exam record deleted successfully.</p>";
    } else {
        echo "<p>Error deleting record: " . $conn->error . "</p>";
    }

    $stmt->close();
    $conn->close();

    echo '<a href="view_schedule.php">Go back to schedule</a>';
}
?>
<html>
<button onclick="window.location.href='adminpanel.html'">Back to Form</button></html>
