<?php
include 'db.php';
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $branch_name = $_POST['branch_name'];
    $students = $_POST['students'];

    foreach ($students as $student) {
        $rollno = $student['rollno'];
        $year = $student['year'];
        $name = $student['name'];
        $email = $student['email'];
        $password = $rollno; // Storing roll number as password

        $sql = "INSERT INTO students (rollno, year, name, email, branch_name, password) VALUES ('$rollno', '$year', '$name', '$email', '$branch_name', '$password')";
        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully<br>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

$conn->close();
header("Location: view_std.php");
?>
