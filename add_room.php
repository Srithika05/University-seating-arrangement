<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Room</title>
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
        form {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #f44336;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #e53935;
        }
        .secondary-button {
            background-color: #007bff;
        }
        .secondary-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Add Room</h1>
    <form method="POST" action="process_add_room.php">
        <label for="room_name">Room Name:</label>
        <input type="text" id="room_name" name="room_name" required>
        <br>
        <label for="room_length">Room Length (in feet):</label>
        <input type="number" step="0.01" id="room_length" name="room_length" required>
        <br>
        <label for="room_breadth">Room Breadth (in feet):</label>
        <input type="number" step="0.01" id="room_breadth" name="room_breadth" required>
        <br>
        <input type="submit" value="Add Room">
        <button class="secondary-button" onclick="window.location.href='view_room.php.php'">Seating Arrangement</button>
    </form>
    <br>
    <button onclick="window.location.href='adminpanel.html'">Back to Home</button>
    
</body>
</html>
