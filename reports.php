<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/*
  payroll columns used:
  - employee_id
  - month
*/

$sql = "
SELECT 
    u.name AS employee,
    p.month
FROM payroll p
JOIN users u ON p.employee_id = u.id
ORDER BY p.month DESC
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reports | Payroll System</title>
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
        <a href="employees.php">Employees</a>
        <a href="tasks.php">Tasks</a>
        <a href="performance.php">Performance</a>
        <a href="payroll.php">Payroll</a>
        <a class="active" href="reports.php">Reports</a>
    </div>

    <div class="main">
        <div class="card">
            <h2>Payroll Reports</h2>

            <table>
                <tr>
                    <th>Employee</th>
                    <th>Month</th>
                </tr>

                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['employee']) ?></td>
                        <td><?= htmlspecialchars($row['month']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2" style="text-align:center;color:#888;">
                            No payroll records found
                        </td>
                    </tr>
                <?php endif; ?>

            </table>
        </div>
    </div>

</div>

</body>
</html>
