<?php
require_once('fpdf.php');

$dbHost = 'localhost';
$dbName = 'certificates';
$dbUser = 'root';
$dbPass = '';

// Create a new database connection
$conn = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);

// Fetch the last certificate information from the database
$stmt = $conn->query('SELECT * FROM info ORDER BY id DESC LIMIT 1');
$info = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch the last course information from the database
$stmt = $conn->query('SELECT * FROM scada');
$scada = $stmt->fetch(PDO::FETCH_ASSOC);

// Extend the FPDF class to create a custom header and footer
class PDF extends FPDF {
    // Watermark text
    private $watermark;
    
    // Set the watermark text
    public function setWatermark($text) {
        $this->watermark = $text;
    }

    // Add the watermark to each page
    public function Header() {
        $this->SetFont('Times', 'B', 5.5);
        $this->SetTextColor(200, 200, 200);
        
        $x = 3; // Starting x position
        $y = 4; // Starting y position
        $spacing = 3; // Spacing between watermarks
        
        while ($y < $this->h) {
            $this->Text($x, $y, $this->watermark);
            $y += $spacing;
        }
    }
}

// Create a new PDF object
$pdf = new PDF();
$pdf->setWatermark('Harare Institute of Technology Technology Transfer, Licensing and Commercialization Center Harare Institute of Technology Technology Transfer, Licensing and Commercialization Center Harare Institute of Technology Technology Transfer, Licensing and Commercialization  ');

$pdf->AddPage();

$pdf->SetTextColor(0, 0, 0);
// Add the logo
$pdf->Image('logo.png', 80, 20, 60, 0, 'PNG'); // Increase the width to 80
$pdf->SetTextColor(63, 71, 146);
// Set Y position for the first text after the image
$y = 60; // Adjust the value as needed

// Set the Y position
$pdf->SetY($y);
$pdf->Ln(10);
// Add the first text
$pdf->SetFont('Times', 'B', 24);
$pdf->Cell(0, 0, 'CERTIFICATE OF ATTENDANCE', 0, 1, 'C');

$pdf->Ln(15);
$pdf->SetFont('Times', 'B', 20);

$pdf->SetFont('Times', '', 12);
$pdf->SetTextColor(9, 30, 62);
$pdf->Cell(0, 0, 'This is to certify that', 0, 1, 'C');
$pdf->Ln(15);
// Add the name
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', 'BI', 20);
$pdf->Cell(0, 0, $info['fname'], 0, 1, 'C');
$pdf->Ln(15);
$pdf->SetTextColor(9, 30, 62);
$pdf->SetFont('Times', '', 12);
$pdf->Cell(0, 0, 'has successfully undergone training in', 0, 1, 'C');
$pdf->Ln(20);
// Add the course
$pdf->SetFont('Times', 'B', 20);
$pdf->SetTextColor(63, 71, 146);
$pdf->Cell(0, 0,  'CYBER SECURITY HYGIENE WORKSHOP', 0, 1, 'C');
$pdf->Ln(25);
/*$pdf->SetFont('Times', '', 14);
$pdf->SetTextColor(63, 71, 146);;
$pdf->Cell(0, 0, $scada['module1'], 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, $scada['module2'], 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, $scada['module3'], 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetFont('Times', '', 14);
$pdf->SetTextColor(63, 71, 146);;
$pdf->Cell(0, 0, $scada['module4'], 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, $scada['module5'], 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, $scada['module6'], 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, $scada['module7'], 0, 1, 'C');
$pdf->Ln(15);*/


$pdf->Ln(5);
// Add the date
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', 'B', 14);
$pdf->Cell(0, 0,  $info['dateAttended'], 0, 1, 'C');
$pdf->Ln(40);
// Add the signatures
//$pdf->SetY(-60)
$pdf->SetTextColor(60, 60, 120);
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, '          ____________________________                    ____________________________', 0, 0, 'L');
//$pdf->Cell(0, -30, '                                      ____________________________', 0, 1, 'R');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', 'B', 14);
$pdf->Cell(0, 12, '                    Vice Chancellor                                                          Director', 0, 0, 'L');
//$pdf->Cell(0,12, 'Director', 0, 1, 'R');
$pdf->Ln(10);
$pdf->Cell(0, 8, '      Harare Institute of Technology                                      Technology Transfer,', 0, 0, 'L');
//$pdf->Cell(0, 8, 'Technology Transfer,', 0, 0, 'R');
$pdf->Ln(8);
$pdf->Cell(0, 8, '                                                                                        Licensing & Commercialization', 0, 0, 'L');
$pdf->Ln(8);
$pdf->Cell(0, 8, '                                                                                                         Centre', 0, 0, 'L');
$pdf->Ln(35);
//$pdf->Ln(5);
$pdf->SetTextColor(255, 0, 0);
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, 'HITLC240413', 0, 1, 'R');
$pdf->Ln(10);


//$pdf->Cell(0, 0, 'Licensing & Commercialization ', 0, 0, 'R');
//$pdf->Cell(0, 0, 'Center ', 0, 0, 'R');
// Output the PDF

$pdf->Output('');
