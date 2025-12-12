<?php
session_start();

// Protect page
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: index.php");
    exit();
}

// Example data
$members = [
    "Dev" => ["Frontend UI", "Bug fixing"],
    "Kumar" => ["Backend API", "Database design"]
];
?>
<?php include "navbar.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styles/style.css">
    <title>Admin Panel</title>
</head>
<body>
    <a href="index.php" class="sign">Login</a>
<div class="cont">
    <?php foreach($members as $name => $tasks): ?>
    <div class="card">
        <h3><?= $name ?></h3>
        <ul class="task-list">
            <?php foreach($tasks as $t): ?>
            <li><?= $t ?></li>
            <?php endforeach; ?>
        </ul>
        <button class="but">+ Give Task</button>
    </div>
    <?php endforeach; ?>
</div>
</body>
</html>
