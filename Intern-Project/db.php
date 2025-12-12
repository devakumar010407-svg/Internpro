<?php
$conn = mysqli_connect("localhost", "root", "", "intern");

echo "Connected successfully";
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
