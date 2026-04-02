<?php
require('fpdf.php');
require_once 'config.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM payroll WHERE id='$id'");
$row = $result->fetch_assoc();

// SAFE VALUES
$emp_no = $row['emp_no'];
$gross = $row['gross_pay'];
$deductions = $row['total_deductions'];
$net = $row['net_pay'];
$date = $row['payroll_date'];

// CREATE PDF
$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'PAYSLIP',0,1,'C');

$pdf->SetFont('Arial','',12);
$pdf->Cell(100,10,'Employee No: '.$emp_no,0,1);
$pdf->Cell(100,10,'Date: '.$date,0,1);

$pdf->Ln(5);

$pdf->Cell(100,10,'Gross Pay: '.$gross,0,1);
$pdf->Cell(100,10,'Deductions: '.$deductions,0,1);
$pdf->Cell(100,10,'Net Pay: '.$net,0,1);

$pdf->Output();
exit;
?>