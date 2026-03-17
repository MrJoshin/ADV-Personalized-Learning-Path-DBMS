<?php
// db.php - Database connection (include in every file)
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "learning_path_db";
$port = 3307;

$conn = new mysqli($host, $user, $pass, $db, $port);
if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
