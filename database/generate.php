<?php

require ('configuration.php');

$mysqli = new mysqli("localhost","root","", "cert");

$name= $name;
$course= $course;
$modules=$modules;

while (ob_get_level())
ob_end_clean();
header("Content-Encoding: None", true);
require('fpdf.php');
include ('configuration.php');

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Certificate of Completion', 0, 1, 'C');
$pdf->Ln(10);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'This is to certify that', 0, 1, 'C');
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, $name, 0, 1, 'C');
$pdf->Ln(10);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'has successfully completed the course:', 0, 1, 'C');
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, $course, 0, 1, 'C');
$pdf->Ln(10);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'with the following modules:', 0, 1, 'C');
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 12);
if (!is_array($modules)) {
    $modules = [$modules];
}
foreach ($modules as $module) {
    $pdf->Cell(0, 10, $module, 0, 1, 'C');
}
$pdf->Ln(10);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Date: ' . date('Y-m-d'), 0, 1, 'R');
$pdf->Output('certificate.pdf', 'D');
?>
        <header> Certyfy </header>
<link rel="stylesheet" type="text/css" href="style.css">
<center> <br> <form method="post" style=" text-align: center;
">
    <input type="text" name="name" placeholder= "Enter the name"> <br>
    <input type="text" name="course" placeholder= "Enter the course"> <br>
    <input type="text" name="modules" placeholder= "Module "> <br>
    <input type="submit" name="submit" value="GENERATE" id="button">
</form>
</center>