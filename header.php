<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<div class="navbar">
    <div class="logo">Payroll System</div>
    <div class="user">
        <?= htmlspecialchars($_SESSION['name']) ?> |
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>
