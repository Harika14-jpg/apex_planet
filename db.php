<?php
include "db.php";"
$servername = "localhost:3307"; // if you changed port
$username = "root";
$password = "";
$database = "portfolio";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
