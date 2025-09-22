<?php
// includes/db.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "remkon_final";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>