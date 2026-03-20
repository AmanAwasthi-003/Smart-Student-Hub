<?php
session_start();
require_once "config.php";
$errors = "";
$success = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['username'])) {
        $user = $_POST['username'];
    } 
    else {
        $user = "";
    }
    if (isset($_POST['password'])) {
        $password = $_POST['password'];
    } 
    else {
        $password = "";
    }
    if (isset($_POST['role'])) {
        $role = $_POST['role'];
    } 
    else {
        $role = "";
    }
    if (!preg_match("/^[a-zA-Z]+$/", $user)) {
        $errors = "Username must contain letters only (A-Z, a-z).";
    } 
    elseif (strlen($password) < 5 || 
        !preg_match('/[A-Za-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[\W_]/', $password)) {
        $errors = "Password must be at least 5 characters and include letters, numbers and symbols.";
    } 
    elseif ($role != "student" && $role != "faculty" && $role != "admin") {
        $errors = "Select a valid role.";
    } 
    else {
        $check_sql = "SELECT * FROM users WHERE username='$user'";
        $check = mysqli_query($conn, $check_sql);
        if (mysqli_num_rows($check) > 0) {
            $errors = "This username is already registered.";
        } 
        else {
            $insert_sql = "INSERT INTO users (username,password,role) VALUES ('$user','$password','$role')";
            if (mysqli_query($conn, $insert_sql)) {
                $success = "Registration successful. You can login now.";
            } 
            else {
                $errors = "Registration failed. Try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Register - Smart Student Hub</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h2>Register</h2>
        <?php
        if ($errors != "") {
            echo "<p class='error'>$errors</p>";
        }
        if ($success != "") {
            echo "<p class='success'>$success</p>";
        }
        ?>
        <form method="POST" action="register.php">
            Username:<br>
            <input type="text" name="username" required><br><br>
            Password:<br>
            <input type="password" name="password" required><br>
            <small>Password must have letters, numbers and symbols (min 5 chars)</small><br><br>
            Role:<br>
            <label>Student</label><input type="radio" name="role" value="student">
            <label>Faculty</label><input type="radio" name="role" value="faculty">
            <label>Admin</label><input type="radio" name="role" value="admin"><br><br>
            <input type="submit" value="Register"><br><br>
            <p style="text-align:center;">Already registered? <a href="login.php">Login here</a></p>
        </form>
    </body>
</html>