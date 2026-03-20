<?php
/*
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "smart_student_hub"; 
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','faculty','admin') NOT NULL
)";
mysqli_query($conn, $sql_users);
$sql_achievements = "CREATE TABLE IF NOT EXISTS achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_type VARCHAR(50),
    status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
    upload_date DATE DEFAULT (CURRENT_DATE),
    verified_on DATE DEFAULT NULL,
    verified_by VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
)";
mysqli_query($conn, $sql_achievements);
*/
?>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "smart_student_hub"; 

// Step 1: Connect without database
$conn = mysqli_connect($servername, $username, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Step 2: Create database if not exists
$sql_db = "CREATE DATABASE IF NOT EXISTS $dbname";
if (!mysqli_query($conn, $sql_db)) {
    die("Error creating database: " . mysqli_error($conn));
}

// Step 3: Select the database
mysqli_select_db($conn, $dbname);

// Step 4: Create users table
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','faculty','admin') NOT NULL
)";
mysqli_query($conn, $sql_users);

// Step 5: Create achievements table
$sql_achievements = "CREATE TABLE IF NOT EXISTS achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_type VARCHAR(50),
    status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
    upload_date DATE DEFAULT (CURRENT_DATE),
    verified_on DATE DEFAULT NULL,
    verified_by VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
)";
mysqli_query($conn, $sql_achievements);
?>