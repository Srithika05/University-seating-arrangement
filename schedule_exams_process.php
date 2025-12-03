<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection (update with your credentials)
    $servername = "localhost";
    $username = "root";
    $password = "srithika05";
    $dbname = "course_db";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $num_exams = $_POST['num_exams'];
    $year = $_POST['year'];
    $branch = $_POST['branch'];
    $type_of_exam = $_POST['type_of_exam'];

    for ($i = 0; $i < $num_exams; $i++) {
        $course_name = $_POST['course_name'][$i];
        $exam_date = $_POST['exam_date'][$i];
        $time_of_day = $_POST['time_of_day_' . ($i + 1)];

        $sql = "INSERT INTO exams (course_name, exam_date, time_of_day, type_of_exam, year, branch) 
                VALUES ('$course_name', '$exam_date', '$time_of_day', '$type_of_exam', '$year', '$branch')";

        if (!$conn->query($sql)) {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    echo "<p>Exams scheduled successfully.</p>";
    echo '<a href="view_schedule.php">View Schedule</a>';

    $conn->close();
}
?>
