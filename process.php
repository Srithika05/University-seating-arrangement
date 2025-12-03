<?php
$servername = "localhost";
$username = "root";
$password = "sandeep05";
$dbname = "course_db"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$roll_number = $_POST['roll_number'];
$year = $_POST['year'];
$branch = $_POST['branch'];

// Escape user inputs for security
$roll_number = $conn->real_escape_string($roll_number);
$year = $conn->real_escape_string($year);
$branch = $conn->real_escape_string($branch);

// Query to check for matching record
$sql = "SELECT * FROM exams WHERE  year = '$year' AND branch = '$branch'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // If a matching record is found
    header("Location: view_schedule.php"); // Replace navigate_page.php with your actual navigation page
    exit();
} else {
    echo "<p>No matching records found. Please check your input and try again.</p>";
}

$conn->close();
?>
