<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "job_portal";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Optional (debug mode)
mysqli_set_charset($conn, "utf8");

?>