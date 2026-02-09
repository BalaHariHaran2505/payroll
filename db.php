<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "admin12",
    "payroll_db",
    3306
);

if (!$conn) {
    die("DB Connection Failed: " . mysqli_connect_error());
}
?>
