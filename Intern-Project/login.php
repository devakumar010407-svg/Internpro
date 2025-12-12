<?php
session_start();
include "db.php";

$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);


$admin_sql = "SELECT * FROM ad WHERE email='$email' AND password='$password'";
$admin_result = mysqli_query($conn, $admin_sql);

if (!$admin_result) {
    die("Query Error: " . mysqli_error($conn));
}
if ($admin_result && mysqli_num_rows($admin_result) > 0) {

    $_SESSION['role'] = "admin";
    $_SESSION['user'] = $email;
    header("Location: home.php");
    exit();
} else {

    echo "<script>alert('Invalid email or password'); window.location='index.php';</script>";
    exit();
}
?>
