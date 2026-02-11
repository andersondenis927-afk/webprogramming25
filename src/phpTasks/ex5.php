<?php
$servername = "localhost";
$username = "testuser";
$password = "W9q12asW123.";

// create new connection
$conn = new mysqli($servername, $username, $password);

// check if connection is established
if ($conn->connect_error) {
    die("Connectiom failed: " . $conn->connect_error)
}
echo "Connected successfuly";

$conn->close();
?>