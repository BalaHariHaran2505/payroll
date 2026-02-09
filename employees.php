<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$error = "";
$success = "";

/* ADD EMPLOYEE */
$error = "";
$success = "";

/* ADD EMPLOYEE */
if (isset($_POST['add'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $department = trim($_POST['department']);
    $salary = intval($_POST['salary']);

    if ($name && $email && $password && $department && $salary > 0) {

        // CHECK DUPLICATE EMAIL
        $check = mysqli_query($conn,
            "SELECT id FROM users WHERE email='$email' LIMIT 1"
        );

        if (mysqli_num_rows($check) > 0) {
            $error = "Employee with this email already exists";
        } else {

            // INSERT INTO USERS
            mysqli_query($conn,
                "INSERT INTO users (name,email,password,role)
                 VALUES ('$name','$email','$password','employee')"
            );

            $user_id = mysqli_insert_id($conn);

            // INSERT INTO EMPLOYEES
            mysqli_query($conn,
                "INSERT INTO employees (user_id,department,salary)
                 VALUES ($user_id,'$department',$salary)"
            );

            $success = "Employee added successfully";
        }
    } else {
        $error = "All fields are required";
    }
}


/* FETCH EMPLOYEES */
$employees = mysqli_query($conn,"
    SELECT 
        u.id,
        u.name,
        u.email,
        e.department,
        e.salary
    FROM users u
    INNER JOIN employees e ON u.id = e.user_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>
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
    <a class="active" href="employees.php">Employees</a>
    <a href="tasks.php">Tasks</a>
    <a href="performance.php">Performance</a>
    <a href="payroll.php">Payroll</a>
    <a href="reports.php">Reports</a>
</div>

<div class="main">

<div class="card">
    <h2>Add Employee</h2>




    <?php if ($error): ?>
        <p style="color:#ff6b6b"><?= $error ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p style="color:#4caf50"><?= $success ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Employee Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="password" placeholder="Password" required>
        <input type="text" name="department" placeholder="Department" required>
        <input type="number" name="salary" placeholder="Salary" required>
        <button type="submit" name="add">Add Employee</button>
    </form>
</div>

<div class="card">
    <h2>Employees</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Salary</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($employees)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['department'] ?></td>
            <td><?= $row['salary'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</div>
</div>

</body>
</html>
