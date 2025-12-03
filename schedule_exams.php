<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num_exams = $_POST['num_exams'];
    $year = $_POST['year'];
    $branch = $_POST['branch'];
    $type_of_exam = $_POST['type_of_exam'];

    // Database connection (update with your credentials)
    $servername = "localhost";
    $username = "root";
    $password = "srithika05";
    $dbname = "course_db";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Schedule Exams</title>
        <style>
            body {
                background-color: peachpuff;
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
            }
            .form-container {
                max-width: 800px;
                margin: 20px auto;
                padding: 20px;
                background-color: #fff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }
            label, input, select, fieldset, button {
                display: block;
                margin-top: 10px;
                width: calc(100% - 22px);
                padding: 10px;
                border-radius: 4px;
                border: 1px solid #ccc;
            }
            fieldset {
                border: 1px solid #ddd;
                padding: 10px;
            }
            button {
                background-color: #4CAF50;
                color: white;
                border: none;
                cursor: pointer;
            }
            button:hover {
                background-color: #45a049;
            }
        </style>
    </head>
    <body>
        <div class="form-container">
            <h2>Schedule Exams</h2>
            <form action="schedule_exams_process.php" method="post">';
    
    for ($i = 1; $i <= $num_exams; $i++) {
        echo "<h3>Exam $i</h3>";
        echo '<label for="course_name_' . $i . '">Course Name:</label>';
        echo '<input type="text" id="course_name_' . $i . '" name="course_name[]" required>';
        
        echo '<label for="exam_date_' . $i . '">Exam Date:</label>';
        echo '<input type="date" id="exam_date_' . $i . '" name="exam_date[]" min="' . date('Y-m-d') . '" required>';
        
        echo '<fieldset>
                <legend>Time of Day:</legend>
                <input type="radio" id="forenoon_' . $i . '" name="time_of_day_' . $i . '" value="Forenoon" required>
                <label for="forenoon_' . $i . '">Forenoon</label>
                <input type="radio" id="afternoon_' . $i . '" name="time_of_day_' . $i . '" value="Afternoon" required>
                <label for="afternoon_' . $i . '">Afternoon</label>
              </fieldset>';
    }
    
    echo '<input type="hidden" name="num_exams" value="' . $num_exams . '">
          <input type="hidden" name="year" value="' . $year . '">
          <input type="hidden" name="branch" value="' . $branch . '">
          <input type="hidden" name="type_of_exam" value="' . $type_of_exam . '">
          <button type="submit">Schedule Exams</button>
        </form>
    </div>
    </body>
    </html>';
}
?>
