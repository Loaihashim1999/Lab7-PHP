<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "university";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// Use UTF-8 charset to avoid charset-related injection issues
mysqli_set_charset($conn, 'utf8mb4');
?>
