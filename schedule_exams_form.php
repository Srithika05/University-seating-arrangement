<!DOCTYPE html>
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
        <form action="schedule_exams.php" method="post">
            <label for="num_exams">Number of Exams:</label>
            <input type="number" id="num_exams" name="num_exams" min="1" required>

            <label for="year">Year:</label>
            <select id="year" name="year" required>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>

            <label for="branch">Branch:</label>
            <input type="text" id="branch" name="branch" required>

            <label for="type_of_exam">Type of Exam:</label>
            <select id="type_of_exam" name="type_of_exam" required>
                <option value="Semester">Semester</option>
                <option value="Arrear">Arrear</option>
            </select>

            <button type="submit">Proceed to Schedule Exams</button>
        </form>
    </div>
</body>
</html>
