<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO stdusers (username, password) VALUES ('$username', '$password')";
    if ($conn->query($sql) === TRUE) {
        echo "New user registered successfully.";
        header("Location: loginstudents.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="stylesoflog.css">
</head>
<body>
    <div class="form-container">
        <h2><b>REGISTER</b></h2>
        <form method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="number" class="form-control" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="number" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-custom">Register</button>
        </form>
        <a href="loginstudents.php" class="register-link">Already have an account? Login here</a>
    </div>
</body>
</html>
