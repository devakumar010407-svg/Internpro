<?php
$projects = [
    "Frontend" => "Completed",
    "Backend" => "In Progress",
    "UI/UX" => "Completed",
    "API" => "Pending"
];
?>
<?php include "navbar.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styles/style.css">
    <title>Projects</title>
</head>

<a href="index.php" class="sign">Login</a>


<div class="navbar">Project Status</div>

<div class="cont">

    <?php foreach($projects as $name => $status): ?>
    <div class="card">
        <h3><?= $name ?></h3>
        <p>Status: <b><?= $status ?></b></p>
    </div>
    <?php endforeach; ?>

</div>
</body>
</html>
