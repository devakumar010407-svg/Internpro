<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="topn">
    <a href="home.php">Home</a>
    <a href="projects.php">Projects</a>
    <a href="members.php">Members</a>
        
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == "admin"): ?>
        <a href="admin.php">Admin Panel</a>
    <?php endif; ?>

</nav>
