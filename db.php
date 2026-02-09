<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ladder_forms_db"; // change database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed");
}
?>
