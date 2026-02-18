<?php
$host = "localhost"; // or 127.0.0.1
$username = "root"; // default username for XAMPP/WAMP
$password = ""; // empty if you haven't set any
$database = "placement_cell"; // your database name

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
