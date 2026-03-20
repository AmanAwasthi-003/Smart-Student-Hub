<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
$q = "SELECT a.file_name, a.status, a.upload_date, a.verified_on, a.verified_by, u.username AS student_name
      FROM achievements a
      JOIN users u ON a.student_id = u.id
      ORDER BY a.upload_date DESC";
$res = mysqli_query($conn, $q);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Admin - Smart Student Hub</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h2>Welcome, <?php echo $username; ?> (Admin)</h2>
        <p><a href="logout.php">Logout</a></p>
        <h3>All Submissions</h3>
        <table>
            <tr>
                <th>Student Name</th>
                <th>File</th>
                <th>File Status</th>
                <th>Submitted On</th>
                <th>Verified On</th>
                <th>Verified By</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<tr>";
                echo "<td>" . $row['student_name'] . "</td>";
                echo "<td><a href='Uploads/" . htmlspecialchars($row['file_name']) . "' target='_blank'>" . htmlspecialchars($row['file_name']) . "</a></td>";
                echo "<td>" . $row['status'] . "</td>";
                echo "<td>" . date('d-m-Y', strtotime($row['upload_date'])) . "</td>";
                echo "<td>" . ($row['verified_on'] ? date('d-m-Y', strtotime($row['verified_on'])) : '-') . "</td>";
                echo "<td>" . ($row['verified_by'] ? $row['verified_by'] : '-') . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </body>
</html>