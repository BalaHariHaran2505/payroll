<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION['uid']) || $_SESSION['role'] !== 'employee') {
    header("Location: ../auth/login.php");
    exit;
}

$uid = (int)$_SESSION['uid'];

/* GET emp_id */
$empQ = mysqli_query($conn,"
    SELECT emp_id FROM employees WHERE user_id = $uid
");
$emp = mysqli_fetch_assoc($empQ);
$emp_id = (int)$emp['emp_id'];

/* TODAY */
$today = date('Y-m-d');

/* CHECK TODAY ATTENDANCE */
$todayQ = mysqli_query($conn,"
    SELECT * FROM attendance 
    WHERE employee_id = $emp_id AND date = '$today'
");
$todayRow = mysqli_fetch_assoc($todayQ);

/* CHECK IN */
if (isset($_POST['check_in']) && !$todayRow) {
    mysqli_query($conn,"
        INSERT INTO attendance (employee_id, date, check_in, status)
        VALUES ($emp_id, '$today', CURTIME(), 'Present')
    ");
    header("Location: attendance.php");
    exit;
}

/* CHECK OUT */
if (isset($_POST['check_out']) && $todayRow && !$todayRow['check_out']) {
    mysqli_query($conn,"
        UPDATE attendance
        SET check_out = CURTIME()
        WHERE id = {$todayRow['id']}
    ");
    header("Location: attendance.php");
    exit;
}

/* FETCH HISTORY */
$history = mysqli_query($conn,"
    SELECT * FROM attendance
    WHERE employee_id = $emp_id
    ORDER BY date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="main">
    <h2>My Attendance</h2>

    <!-- ACTIONS -->
    <form method="POST" style="margin-bottom:20px;">
        <?php if (!$todayRow) { ?>
            <button name="check_in">Check In</button>
        <?php } elseif (!$todayRow['check_out']) { ?>
            <button name="check_out">Check Out</button>
        <?php } else { ?>
            <p>✅ Attendance completed for today</p>
        <?php } ?>
    </form>

    <!-- HISTORY -->
    <table>
        <tr>
            <th>Date</th>
            <th>Check In</th>
            <th>Check Out</th>
            <th>Status</th>
        </tr>

        <?php while($a = mysqli_fetch_assoc($history)) { ?>
        <tr>
            <td><?= $a['date'] ?></td>
            <td><?= $a['check_in'] ?? '-' ?></td>
            <td><?= $a['check_out'] ?? '-' ?></td>
            <td><?= $a['status'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
