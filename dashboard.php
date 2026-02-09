<?php
session_start();
require_once("../config/db.php");

/* AUTH CHECK */
if (!isset($_SESSION['uid']) || $_SESSION['role'] !== 'employee') {
    header("Location: ../auth/login.php");
    exit;
}

$uid = (int)$_SESSION['uid'];

/* GET EMPLOYEE ID */
$empQ = mysqli_query($conn, "
    SELECT emp_id 
    FROM employees 
    WHERE user_id = $uid
");

if (!$empQ || mysqli_num_rows($empQ) === 0) {
    die("Employee record not found");
}

$emp = mysqli_fetch_assoc($empQ);
$emp_id = (int)$emp['emp_id'];

/* LATEST SALARY */
$salaryQ = mysqli_query($conn, "
    SELECT net_salary 
    FROM payroll 
    WHERE employee_id = $emp_id
    ORDER BY created_at DESC 
    LIMIT 1
");

$latest_salary = mysqli_num_rows($salaryQ)
    ? mysqli_fetch_assoc($salaryQ)['net_salary']
    : 0;

/* LATEST PERFORMANCE (⚠ uses emp_id, NOT employee_id) */
$perfQ = mysqli_query($conn, "
    SELECT score, month 
    FROM performance 
    WHERE emp_id = $emp_id
    ORDER BY emp_id DESC 
    LIMIT 1
");

$performance = mysqli_num_rows($perfQ)
    ? mysqli_fetch_assoc($perfQ)
    : ['score' => 0, 'month' => 'N/A'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<!-- HEADER -->
<div class="navbar">
    <div class="logo">Payroll System</div>
    <div class="user">
        <?= htmlspecialchars($_SESSION['name']) ?> |
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h4>EMPLOYEE</h4>
        <a class="active" href="dashboard.php">Dashboard</a>
        <a href="performance.php">Performance</a>
        <a href="payslip.php">Payslip</a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <div class="cards">
            <div class="card">
                <h3>Rs. <?= number_format($latest_salary) ?></h3>
                <p>Latest Salary</p>
            </div>

            <div class="card">
                <h3><?= (int)$performance['score'] ?>%</h3>
                <p>Performance Score</p>
            </div>
        </div>

        <div class="card big">
            <h2>Welcome</h2>
                Latest performance:
                <strong><?= htmlspecialchars($performance['month']) ?></strong>
            </p>
        </div>

    </div>
</div>

</body>
</html>
