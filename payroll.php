<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* GENERATE PAYROLL */
if (isset($_POST['generate'])) {

    $emp   = intval($_POST['employee']);
    $month = trim($_POST['month']);
    $base  = intval($_POST['base_salary']);

    // Bonus components
    $performance = intval($_POST['performance_bonus']);
    $overtime    = intval($_POST['overtime_bonus']);
    $incentive   = intval($_POST['incentive_bonus']);

    // Deduction components
    $tax     = intval($_POST['tax']);
    $leave   = intval($_POST['leave_deduction']);
    $other   = intval($_POST['other_deduction']);

    // Final calculations
    $total_bonus = $performance + $overtime + $incentive;
    $total_ded   = $tax + $leave + $other;
    $net_salary  = $base + $total_bonus - $total_ded;

    mysqli_query($conn,"
        INSERT INTO payroll 
        (employee_id, month, base_salary, bonus, deductions, net_salary)
        VALUES 
        ($emp, '$month', $base, $total_bonus, $total_ded, $net_salary)
    ");
}

/* FETCH DATA */
$emps = mysqli_query($conn,"SELECT id, name FROM users WHERE role='employee'");

$rows = mysqli_query($conn,"
    SELECT p.*, u.name 
    FROM payroll p 
    JOIN users u ON p.employee_id = u.id
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Payroll</title>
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
    <a href="employees.php">Employees</a>
    <a href="tasks.php">Tasks</a>
    <a href="performance.php">Performance</a>
    <a class="active" href="payroll.php">Payroll</a>
    <a href="reports.php">Reports</a>
</div>

<div class="main">

<div class="card">
<h2>Generate Payroll</h2>

<form method="POST">

<select name="select employee" required>
<?php while($e = mysqli_fetch_assoc($emps)) { ?>
<option value="<?= $e['id'] ?>"><?= $e['name'] ?></option>
<?php } ?>
</select>

<input type="text" name="month" placeholder="Month (April 2024)" required>
<input type="number" name="base_salary" placeholder="Base Salary" required>

<hr style="opacity:0.2">

<h4>Bonus</h4>
<input type="number" name="performance_bonus" placeholder="Performance Bonus">
<input type="number" name="overtime_bonus" placeholder="Overtime Pay">
<input type="number" name="incentive_bonus" placeholder="Incentives">

<hr style="opacity:0.2">

<h4>Deductions</h4>
<input type="number" name="tax" placeholder="Tax Deduction">
<input type="number" name="leave_deduction" placeholder="Leave Deduction">
<input type="number" name="other_deduction" placeholder="Other Deductions">

<button type="submit" name="generate">Generate Payroll</button>

</form>
</div>

<div class="card">
<h2>Payroll Records</h2>

<table>
<tr>
<th>Employee</th>
<th>Month</th>
<th>Base</th>
<th>Bonus</th>
<th>Deductions</th>
<th>Net Salary</th>
</tr>

<?php while($r = mysqli_fetch_assoc($rows)) { ?>
<tr>
<td><?= $r['name'] ?></td>
<td><?= $r['month'] ?></td>
<td>₹<?= $r['base_salary'] ?></td>
<td>₹<?= $r['bonus'] ?></td>
<td>₹<?= $r['deductions'] ?></td>
<td><b>₹<?= $r['net_salary'] ?></b></td>
</tr>
<?php } ?>

</table>
</div>

</div>
</div>

</body>
</html>
