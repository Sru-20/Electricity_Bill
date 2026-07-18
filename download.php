<?php

require('fpdf/fpdf.php');

$month=$_POST['month'];
$name=$_POST['name'];
$address=$_POST['address'];
$mobile=$_POST['mobile'];
$units=$_POST['units'];
$amount=$_POST['amount'];

$pdf=new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',18);
$pdf->Cell(190,10,'Electricity Bill',0,1,'C');

$pdf->Ln(10);

$pdf->SetFont('Arial','',12);

$pdf->Cell(60,10,'Month');
$pdf->Cell(100,10,$month);
$pdf->Ln();

$pdf->Cell(60,10,'Customer Name');
$pdf->Cell(100,10,$name);
$pdf->Ln();

$pdf->Cell(60,10,'Address');
$pdf->Cell(100,10,$address);
$pdf->Ln();

$pdf->Cell(60,10,'Mobile');
$pdf->Cell(100,10,$mobile);
$pdf->Ln();

$pdf->Cell(60,10,'Units');
$pdf->Cell(100,10,$units);
$pdf->Ln();

$pdf->Cell(60,10,'Total Bill');
$pdf->Cell(100,10,"Rs. ".number_format($amount,2));
$pdf->Ln();

$pdf->Ln(15);

$pdf->SetFont('Arial','I',12);
$pdf->Cell(190,10,'Thank You!',0,1,'C');

$pdf->Output('D','Electricity_Bill.pdf');

?>