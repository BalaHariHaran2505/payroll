<?php
session_start();
require_once("../config/db.php");

/* AUTH CHECK */
if (!isset($_SESSION['uid']) || $_SESSION['role'] !== 'employee') {
    header("Location: ../auth/login.php");
    exit;
}

$uid = (int)$_SESSION['uid'];

/* GET emp_id FROM employees */
$empQuery = mysqli_query($conn, "
    SELECT emp_id 
    FROM employees 
    WHERE user_id = $uid
");

if (!$empQuery || mysqli_num_rows($empQuery) === 0) {
    die("Employee record not linked.");
}

$emp = mysqli_fetch_assoc($empQuery);
$emp_id = (int)$emp['emp_id'];

/* FETCH PAYSLIPS (WITH payroll.id — THIS WAS MISSING) */
$payslips = mysqli_query($conn, "
    SELECT id, month, base_salary, bonus, deductions, net_salary, created_at
    FROM payroll
    WHERE employee_id = $emp_id
    ORDER BY created_at DESC
");

if (!$payslips) {
    die(mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Payslips</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">Payroll System</div>
    <div class="user">
        <?= htmlspecialchars($_SESSION['name']) ?> |
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="wrapper">

    <div class="sidebar">
        <h4>Menu</h4>
        <a href="dashboard.php">Dashboard</a>
        <a href="tasks.php">Tasks</a>
        <a href="performance.php">Performance</a>
        <a class="active" href="payslip.php">Payslip</a>
    </div>

    <div class="main">
        <div class="card">
            <h2>My Payslips</h2>

            <?php if (mysqli_num_rows($payslips) === 0) { ?>
                <p>No payslips available.</p>
            <?php } else { ?>
                <table>
                    <tr>
                        <th>Month</th>
                        <th>Base</th>
                        <th>Bonus</th>
                        <th>Deductions</th>
                        <th>Net</th>
                        <th>Date</th>
                        <th>PDF</th>
                    </tr>

                    <?php while ($p = mysqli_fetch_assoc($payslips)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($p['month']) ?></td>
                            <td>₹<?= number_format($p['base_salary']) ?></td>
                            <td>₹<?= number_format($p['bonus']) ?></td>
                            <td>₹<?= number_format($p['deductions']) ?></td>
                            <td><strong>₹<?= number_format($p['net_salary']) ?></strong></td>
                            <td><?= date("d M Y", strtotime($p['created_at'])) ?></td>
                            <td>
    <a href="payslip_pdf.php?id=<?= $p['id'] ?>" target="_blank">
        <button>Download PDF</button>
    </a>
</td>

                        </tr>
                    <?php } ?>
                </table>
            <?php } ?>
        </div>
    </div>

</div>
</body>
</html>
