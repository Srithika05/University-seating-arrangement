<?php
// Database connection (update with your credentials)
$servername = "localhost";
$username = "root";
$password = "srithika05";
$dbname = "course_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM exams";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Scheduled Exams</title>
    <style>
        body {
            background-color: peachpuff;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        button {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background-color: #e53935;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Scheduled Exams</h2>
        <table>
            <thead>
                <tr>
                    <th>Course Name</th>
                    <th>Exam Date</th>
                    <th>Time of Day</th>
                    <th>Type of Exam</th>
                    <th>Year</th>
                    <th>Branch</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['course_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['exam_date']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['time_of_day']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['type_of_exam']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['year']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['branch']) . "</td>";
                        echo "<td><form action='delete_exam.php' method='post' style='display:inline;'>
                                  <input type='hidden' name='id' value='" . htmlspecialchars($row['id']) . "'>
                                  <button type='submit'>Delete</button>
                              </form></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No scheduled exams found</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <br>
        <a href="schedule_exams_form.php">Schedule New Exams</a>
        <button onclick="window.location.href='adminpanel.html'">Back to Form</button>
    </div>
</body>
</html>

<?php
$conn->close();
?>
