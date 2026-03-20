<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "student") {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$message = "";
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_FILES['file'])) {
        $file = $_FILES['file'];
        if ($file['error'] == 0) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if ($ext != "png" && $ext != "jpg" && $ext != "pdf") {
                $error = "Only PNG, JPG, PDF files allowed.";
            } 
            elseif ($file['size'] > 500 * 1024) {
                $error = "File must be less than 500KB.";
            } 
            else {
                $uploads_dir = "Uploads";
                if (!is_dir($uploads_dir)) {
                    mkdir($uploads_dir);
                }
                $target = $uploads_dir . "/" . basename($file['name']);
                if (move_uploaded_file($file['tmp_name'], $target)) {
                    $ins_sql = "INSERT INTO achievements (student_id, file_name, file_type, status) VALUES ($user_id, '".$file['name']."', '$ext', 'Pending')";
                    if (mysqli_query($conn, $ins_sql)) {
                        $message = "Submission successful.";
                    } 
                    else {
                        $error = "Database error while saving submission.";
                    }
                } 
                else {
                    $error = "File upload failed.";
                }
            }
        } 
        else {
            $error = "No file uploaded or upload error.";
        }
    } 
    else {
        $error = "No file received.";
    }
}
$q = "SELECT * FROM achievements WHERE student_id=$user_id ORDER BY upload_date DESC";
$res = mysqli_query($conn, $q);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Student - Smart Student Hub</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h2>Welcome, <?php echo $username; ?> (Student)</h2>
        <p><a href="logout.php">Logout</a></p>
        <?php
        if ($error != "") echo "<p class='error'>$error</p>";
        if ($message != "") echo "<p class='success'>$message</p>";
        ?>
        <h3>Submit Your Achievement</h3>
        <div class="container-left">
            <form method="POST" enctype="multipart/form-data" action="student.php">
                <input type="file" name="file" required><br><br>
                <input type="submit" value="Submit">
            </form>
        </div>
        <h3>Your Submissions</h3>
        <table>
            <tr>
                <th>File Name</th>
                <th>File Status</th>
                <th>Submitted On</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<tr>";
                echo "<td><a href='Uploads/" . htmlspecialchars($row['file_name']) . "' target='_blank'>" . htmlspecialchars($row['file_name']) . "</a></td>";
                echo "<td>" . $row['status'] . "</td>";
                echo "<td>" . date('d-m-Y', strtotime($row['upload_date'])) . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </body>
</html>