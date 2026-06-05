<?php
$host = 'localhost';
$dbname = 'midnightscribbles_db';
$username = 'root'; // change if needed
$password = '';     // change if needed

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>