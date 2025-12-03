<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Rooms</title>
    <style>
        body {
            background-color: peachpuff;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        h1 {
            color: #333;
        }
        table {
            width: 80%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            background-color: white;
            border-radius: 10px;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        a {
            color: #f44336;
            text-decoration: none;
            padding: 5px 10px;
            border: 1px solid #f44336;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        }
        a:hover {
            background-color: #f44336;
            color: white;
        }
        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <h1>Room Details</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Room Name</th>
                <th>Room Length</th>
                <th>Room Breadth</th>
                <th>Capacity</th>
                <th>Actions</th>
                <th>Allocate Seats</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include 'db.php';

            $sql = "SELECT * FROM rooms";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["room_name"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["room_length"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["room_breadth"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["capacity"]) . "</td>";
                    echo "<td>
                            <a href='delete_room.php?id=" . urlencode($row["id"]) . "' onclick='return confirm(\"Are you sure you want to delete this room?\")'>Delete</a>
                          </td>";
                    echo "<td>
                            <button onclick=\"window.location.href='selection.php?room=" . urlencode($row["room_name"]) . "'\">Allocate Seats</button>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No records found</td></tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>
    <button onclick="window.location.href='add_room.php'">Back to Home</button>
</body>
</html>
