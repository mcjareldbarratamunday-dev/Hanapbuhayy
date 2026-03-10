<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hanapbuhay";

// MySQLi Connection (ito ang kailangan ng signup.php mo)
$conn = new mysqli($host, $user, $pass, $dbname);

// I-check kung may error sa connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>