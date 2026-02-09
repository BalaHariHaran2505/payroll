<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['uid'])) {
    header("Location: ../auth/login.php");
    exit;
}

$uid = $_SESSION['uid'];

/* FIXED QUERY — NO p.id */
$q = mysqli_query($conn, "
    SELECT p.month, p.score, p.remarks
    FROM performance p
    INNER JOIN employees e ON p.emp_id = e.emp_id
    WHERE e.user_id = $uid
    ORDER BY p.month DESC
    LIMIT 1
");

if (!$q) {
    die(mysqli_error($conn)); // helps debugging
}

$data = mysqli_fetch_assoc($q);
$score = $data['score'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Performance</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">Payroll System</div>
    <div class="user">
        <?= $_SESSION['name'] ?> |
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="wrapper">

<div class="sidebar">
    <h4>Menu</h4>
    <a href="dashboard.php">Dashboard</a>
    <a href="tasks.php">Tasks</a>
    <a class="active" href="performance.php">Performance</a>
    <a href="payslip.php">Payslip</a>
</div>

<div class="main">

<div class="card">
    <h2>My Performance</h2>

    <div class="gauge-box">
        <div class="gauge" style="--val: <?= $score ?>"></div>
        <div class="score"><?= $score ?>%</div>
    </div>

    <?php if ($data) { ?>
        <p style="text-align:center;margin-top:10px;">
            <?= htmlspecialchars($data['month']) ?> —
            <?= htmlspecialchars($data['remarks']) ?>
        </p>
    <?php } else { ?>
        <p style="text-align:center;color:#aaa;">
            No performance data available
        </p>
    <?php } ?>

</div>

</div>
</div>

</body>
</html>
