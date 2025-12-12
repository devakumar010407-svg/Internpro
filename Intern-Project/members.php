<?php
$tasks = [
    "Complete frontend UI",
    "Fix navbar issues",
    "Submit design report"
];
?>
<?php include "navbar.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="styles/style.css">
    <title>Member Tasks</title>
</head>
<body>
 
<a href="index.php" class="sign">Login</a>


<div class="navbar">Member Tasks</div>

<div class="cont">
    <ul class="task-list">
        <?php foreach($tasks as $t): ?>
        <li>
            <?= $t ?>
            <button class="but" onClick="change(this)">✔</button>
        </li>
        <?php endforeach; ?>
    </ul>
</div>
<script>
    function change(but){
        but.classList.toggle("completed")
    }
</script>
</body>
</html>
