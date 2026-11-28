<?php
/*
    Daniel Fryer
    11/25/2026
    This file will be used in all the other files to connect to the database.
*/

// Set the servername, username, password, and the database name
$servername = "localhost";
$username = "student1";
$password = "pass";
$dbname = "baseball_01";

// Make a new connection
$conn = new mysqli(
    $servername,
    $username,
    $password,
    $dbname
);

// Send back if there was a database connection error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>