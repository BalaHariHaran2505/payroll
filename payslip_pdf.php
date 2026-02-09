<?php
session_start();
require_once("../config/db.php");
require_once("../lib/fpdf.php");

/* AUTH CHECK */
if (!isset($_SESSION['uid']) || $_SESSION['role'] !== 'employee') {
    die("Unauthorized access");
}

$uid = (int)$_SESSION['uid'];

/* GET PAYROLL ID */
if (!isset($_GET['id'])) {
    die("Payslip ID missing");
}
$payroll_id = (int)$_GET['id'];

/* FETCH PAYSLIP + EMPLOYEE NAME */
$q = mysqli_query($conn, "
    SELECT 
        u.name AS employee_name,
        p.month,
        p.base_salary,
        p.bonus,
        p.deductions,
        p.net_salary,
        p.created_at
    FROM payroll p
    JOIN employees e ON p.employee_id = e.emp_id
    JOIN users u ON e.user_id = u.id
    WHERE p.id = $payroll_id
      AND u.id = $uid
");

if (!$q || mysqli_num_rows($q) === 0) {
    die("Payslip not found or access denied");
}

$row = mysqli_fetch_assoc($q);

/* GENERATE PDF */
$pdf = new FPDF();
$pdf->AddPage();

/* TITLE */
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,"Salary Payslip",0,1,'C');
$pdf->Ln(5);

/* EMPLOYEE INFO */
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,8,"Employee Name: ".$row['employee_name'],0,1);
$pdf->Cell(0,8,"Month: ".$row['month'],0,1);
$pdf->Ln(5);

/* SALARY DETAILS */
$pdf->Cell(0,8,"Base Salary: Rs. ".number_format($row['base_salary']),0,1);
$pdf->Cell(0,8,"Bonus: Rs. ".number_format($row['bonus']),0,1);
$pdf->Cell(0,8,"Deductions: Rs. ".number_format($row['deductions']),0,1);

$pdf->Ln(3);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,"Net Salary: Rs. ".number_format($row['net_salary']),0,1);

/* FOOTER */
$pdf->Ln(10);
$pdf->SetFont('Arial','',10);
$pdf->Cell(0,8,"Generated on: ".date("d M Y", strtotime($row['created_at'])),0,1);

$pdf->Output("I","Payslip.pdf");
