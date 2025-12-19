<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "school_db";

$conn = mysqli_connect($host, $user, $password, $database);

if ($conn) {
    echo "Database connected successfully";
} else {
    echo "Database connection failed";
}
?>
