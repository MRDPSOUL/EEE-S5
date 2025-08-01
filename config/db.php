<?php
$servername = "localhost";
$username   = "root"; // or your DB username
$password   = "";     // your DB password
$dbname     = "eee"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}
?>