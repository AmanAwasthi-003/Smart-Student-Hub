<?php
session_start();
require_once "config.php";
$errors = "";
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
        $errors = "Invalid password format.";
    } 
    elseif ($role != "student" && $role != "faculty" && $role != "admin") {
        $errors = "Select a valid role.";
    } 
    else {
        $check_sql = "SELECT * FROM users WHERE username='$user' AND password='$password' AND role='$role'";
        $check = mysqli_query($conn, $check_sql);
        if (mysqli_num_rows($check) == 1) {
            $row = mysqli_fetch_assoc($check);
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            if ($role == "student") {
                header("Location: student.php");
                exit();
            } 
            elseif ($role == "faculty") {
                header("Location: faculty.php");
                exit();
            } 
            else {
                header("Location: admin.php");
                exit();
            }
        } 
        else {
            $errors = "Invalid credentials.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Login - Smart Student Hub</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h2>Login</h2>
        <?php
        if ($errors != "") {
            echo "<p class='error'>$errors</p>";
        }
        ?>
        <form method="POST" action="login.php">
            Username:<br>
            <input type="text" name="username" required><br><br>
            Password:<br>
            <input type="password" name="password" required><br><br>
            Role:<br>
            <label>Student</label><input type="radio" name="role" value="student">
            <label>Faculty</label><input type="radio" name="role" value="faculty">
            <label>Admin</label><input type="radio" name="role" value="admin"><br><br>
            <input type="submit" value="Login"><br><br>
            <p style="text-align:center;">New user? <a href="register.php">Register here</a></p>
        </form>
    </body>
</html>