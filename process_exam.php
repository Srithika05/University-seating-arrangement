<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['selected_exams'])) {
    $selectedExams = $_POST['selected_exams'];
    

    $examData = [];
    foreach ($selectedExams as $examId) {
        $sql = "SELECT * FROM exams WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $examId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $examData[] = $result->fetch_assoc();
        }
    }

    $valid = true;
    $firstExam = $examData[0];
    $examDate = $firstExam['exam_date'];
    $timeOfDay = $firstExam['time_of_day'];
    $branches = [];

    foreach ($examData as $exam) {
        if ($exam['exam_date'] != $examDate || $exam['time_of_day'] != $timeOfDay) {
            $valid = false;
            break;
        }
        if (!in_array($exam['branch'], $branches)) {
            $branches[] = $exam['branch'];
        }
    }

    if ($valid) {
        // Retrieve student roll numbers based on selected exams
        $studentsData = [];
        foreach ($branches as $branch) {
            $sql = "SELECT rollno FROM students WHERE branch_name = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $branch);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $studentsData[$branch][] = $row['rollno'];
                }
            }
        }

        // Display student roll numbers
        echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Student Roll Numbers</title><style>body {background-color: peachpuff; font-family: Arial, sans-serif;} table {width: 80%; border-collapse: collapse; margin: 20px auto; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); background-color: white; border-radius: 10px;} th, td {padding: 10px; text-align: left;} th {background-color: #4CAF50; color: white;} tr:nth-child(even) {background-color: #f2f2f2;} tr:hover {background-color: #ddd;} button {padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin-top: 20px;} button:hover {background-color: #45a049;}</style></head><body>";
        echo "<h1>Student Roll Numbers</h1>";
        foreach ($studentsData as $branch => $rollNumbers) {
            echo "<h2>Branch: " . htmlspecialchars($branch) . "</h2>";
            echo "<table border='1'><thead><tr><th>Roll Number</th></tr></thead><tbody>";
            foreach ($rollNumbers as $rollNo) {
                echo "<tr><td>" . htmlspecialchars($rollNo) . "</td></tr>";
            }
            echo "</tbody></table>";
        }
        echo "<form action='allocation.php' method='get'><button type='submit'>Next Page</button></form>";
        echo "</body></html>";

    } else {
        echo "<script>alert('The selected exams do not meet the criteria.'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('No exams selected.'); window.history.back();</script>";
}

$conn->close();
?>
