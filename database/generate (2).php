<?php
require 'tcpdf/tcpdf.php';

$name = $_POST["name"];
$course = $_POST["course"];
$modules = $_POST["modules"];

$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', true);

$pdf->setTitle('Certificate of Completion');

$pdf->AddPage();

$pdf->SetFont('helvetica', '',24);
$pdf->writeHTML
("
<style>
*{
	text-align: center;
	}
	</style>
	<h1> Certificate of Completion </h1>
	<p> This certifies that </p>
	<h2> $name </h2>
	<p>has successfully completed the </p>
	<h2> $course <h2>
	<p> $modules</p>
	");

$pdf->Output($name.'-'.$course.'-'.'certificate.pdf')

?>