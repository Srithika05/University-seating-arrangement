<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $step = $_POST['step'];
    
    if ($step == "1") {
        $username = $_POST['username'];

        $sql = "SELECT * FROM users WHERE username = '$username'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $_SESSION['reset_username'] = $username;
            header("Location: forgot_password.php?step=2");
        } else {
            echo "No user found with that username.";
        }
    } else if ($step == "2") {
        if (!isset($_SESSION['reset_username'])) {
            header("Location: forgot_password.php");
            exit();
        }

        $username = $_SESSION['reset_username'];
        $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

        $sql = "UPDATE users SET password = '$new_password' WHERE username = '$username'";
        if ($conn->query($sql) === TRUE) {
            echo "Password updated successfully.";
            unset($_SESSION['reset_username']);
            header("Location: login.php");
        } else {
            echo "Error updating password: " . $conn->error;
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="stylesoflog.css">
</head>
<body>
    <div class="form-container">
        <h2><b>FORGOT PASSWORD</b></h2>
        <?php if (!isset($_GET['step']) || $_GET['step'] == "1"): ?>
        <form method="post">
            <input type="hidden" name="step" value="1">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <button type="submit" class="btn btn-custom">Submit</button>
        </form>
        <?php elseif ($_GET['step'] == "2" && isset($_SESSION['reset_username'])): ?>
        <form method="post">
            <input type="hidden" name="step" value="2">
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" class="form-control" id="new_password" name="new_password" required>
            </div>
            <button type="submit" class="btn btn-custom">Change Password</button>
        </form>
        <?php endif; ?>
        <a href="login.php" class="register-link">Back to Login</a>
    </div>
</body>
</html>
