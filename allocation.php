<?php
include 'db.php';

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['students_data'])) {
    // Deserialize the roll numbers
    $studentsData = unserialize($_POST['students_data']);

    // Flatten the array of roll numbers
    $allRollNumbers = [];
    foreach ($studentsData as $branch => $rollNumbers) {
        foreach ($rollNumbers as $rollNo) {
            $allRollNumbers[] = $rollNo;
        }
    }

    // Retrieve student details
    $students = [];
    $placeholders = implode(',', array_fill(0, count($allRollNumbers), '?'));
    $sql = "SELECT * FROM students WHERE rollno IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(str_repeat('s', count($allRollNumbers)), ...$allRollNumbers);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
    }

    // Hall capacity
    $hall_capacity = 50; // Example capacity
    $seat_no = 1;
    $allocated_students = [];
    $empty_seats_required = 5;

    // Alternate branches
    $branches = [];
    foreach ($students as $student) {
        $branches[$student['branch_name']][] = $student;
    }

    // First pass: allocate seats alternately if possible
    while (count($allocated_students) < count($students) && count($allocated_students) < $empty_seats_required * 2) {
        foreach ($branches as $branch => $students_in_branch) {
            if (!empty($students_in_branch)) {
                $student = array_shift($branches[$branch]);
                $allocated_students[] = [
                    'student' => $student,
                    'seat_no' => $seat_no++
                ];
                if (count($allocated_students) >= $empty_seats_required * 2) {
                    break 2; // Exit both loops if we've allocated enough for the first round
                }
            }
        }
    }

    // Second pass: allocate remaining seats with null seats in between
    foreach ($branches as $branch => $students_in_branch) {
        while (!empty($students_in_branch)) {
            $student = array_shift($students_in_branch);
            $allocated_students[] = [
                'student' => $student,
                'seat_no' => $seat_no++
            ];
            // Add a null seat after each student
            $allocated_students[] = ['student' => null, 'seat_no' => $seat_no++];
        }
    }

    // Ensure no two consecutive roll numbers are seated together
    $final_allocation = [];
    $previous_roll_no = null;

    foreach ($allocated_students as $allocation) {
        if ($allocation['student'] !== null) {
            if ($previous_roll_no !== null && $allocation['student']['rollno'] == $previous_roll_no + 1) {
                // Add a null seat to ensure no two consecutive roll numbers are together
                $final_allocation[] = ['student' => null, 'seat_no' => $seat_no++];
            }
            $previous_roll_no = $allocation['student']['rollno'];
        }
        $final_allocation[] = $allocation;
    }

    // Remove trailing null seats if any
    while (end($final_allocation)['student'] === null) {
        array_pop($final_allocation);
    }

    // Store seat allocations in the database
    $room_name = "Hall 1"; // Example room name
    foreach ($final_allocation as $allocation) {
        if ($allocation['student'] !== null) {
            $student = $allocation['student'];
            $seat_no = $allocation['seat_no'];

            $sql = "INSERT INTO seats (rollno, seat_no, room_name) VALUES ('{$student['rollno']}', '$seat_no', '$room_name')";
            $conn->query($sql);
        }
    }

    // Display seating arrangement
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Seating Arrangement</title><style>body {background-color: peachpuff; font-family: Arial, sans-serif;} .seat {width: 50px; height: 50px; border: 1px solid #000; display: inline-block; margin: 5px; text-align: center; line-height: 50px; cursor: pointer; background-color: #007BFF; color: white; transition: background-color 0.3s ease;} .seat:hover {background-color: #0056b3;} .null-seat {background-color: #f0f0f0; color: #000;}</style><script>function showDetails(rollno, name, email, branch) {alert(\"Roll No: \" + rollno + \"\\nName: \" + name + \"\\nEmail: \" + email + \"\\nBranch: \" + branch);}</script></head><body>";
    echo "<h1>Seating Arrangement for $room_name</h1><div>";
    foreach ($final_allocation as $allocation) {
        if ($allocation['student'] !== null) {
            echo "<div class='seat' onclick=\"showDetails('{$allocation['student']['rollno']}', '{$allocation['student']['name']}', '{$allocation['student']['email']}', '{$allocation['student']['branch_name']}')\">{$allocation['seat_no']}</div>";
        } else {
            echo "<div class='seat null-seat'>{$allocation['seat_no']}</div>";
        }
    }
    echo "</div><button onclick=\"window.location.href='add_room.php'\">Back to Home</button></body></html>";

} else {
    echo "<script>alert('No students data received.'); window.history.back();</script>";
}

$conn->close();
?>
