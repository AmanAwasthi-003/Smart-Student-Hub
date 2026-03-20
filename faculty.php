<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "faculty") {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
$message = "";
$error = "";
if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    $status = "";
    if ($action == "approve") {
        $status = "Approved";
    } 
    elseif ($action == "reject") {
        $status = "Rejected";
    }
    if ($status != "") {
        $today = date("Y-m-d");
        $update_sql = "UPDATE achievements SET status='$status', verified_on='$today', verified_by='$username' WHERE id=$id";
        if (mysqli_query($conn, $update_sql)) {
            $message = "File " . strtolower($status) . " successfully.";
        } 
        else {
            $error = "Failed to update record.";
        }
    }
}
$q = "SELECT a.id, u.username AS student_name, a.file_name, a.status, a.upload_date, a.verified_on
      FROM achievements a
      JOIN users u ON a.student_id = u.id
      ORDER BY a.upload_date DESC";
$res = mysqli_query($conn, $q);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Faculty - Smart Student Hub</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h2>Welcome, <?php echo $username; ?> (Faculty)</h2>
        <p><a href="logout.php">Logout</a></p>
        <?php
        if ($error != "") echo "<p class='error'>$error</p>";
        if ($message != "") echo "<p class='success'>$message</p>";
        ?>
        <h3>Student Submissions</h3>
        <table>
            <tr>
                <th>Student Name</th>
                <th>File</th>
                <th>Status</th>
                <th>Submitted On</th>
                <th>Verified On</th>
                <th>Action</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<tr>";
                echo "<td>" . $row['student_name'] . "</td>";
                echo "<td><a href='Uploads/" . htmlspecialchars($row['file_name']) . "' target='_blank'>" . htmlspecialchars($row['file_name']) . "</a></td>";
                echo "<td>" . $row['status'] . "</td>";
                echo "<td>" . date('d-m-Y', strtotime($row['upload_date'])) . "</td>";
                echo "<td>" . ($row['verified_on'] ? date('d-m-Y', strtotime($row['verified_on'])) : '-') . "</td>";
                echo "<td><a href='faculty.php?action=approve&id=" . $row['id'] . "'>Approve</a> | 
                      <a href='faculty.php?action=reject&id=" . $row['id'] . "'>Reject</a></td>";
                echo "</tr>";
            }
            ?>
        </table>
    </body>
</html>