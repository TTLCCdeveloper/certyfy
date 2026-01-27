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
$stmt = $conn->query('SELECT * FROM it');
$it = $stmt->fetch(PDO::FETCH_ASSOC);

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
$pdf->setWatermark('Harare Institute of Technology Technology Transfer, Licensing and Commercialization Center Harare Institute of Technology Technology Transfer, Licensing and Commercialization Center Harare Institute Harare Institute of Technology Technology Transfer, Licensing and Commercialization Center Harare Institut ');

$pdf->AddPage();

$pdf->SetTextColor(0, 0, 0);
// Add the logo
$pdf->Image('logo.png', 80, 20, 60, 0, 'PNG'); // Increase the width to 80
$pdf->SetTextColor(63, 71, 146);
// Set Y position for the first text after the image
$y = 60; // Adjust the value as needed

// Set the Y position
$pdf->SetY($y);

// Add the first text
$pdf->SetFont('Times', 'B', 24);
$pdf->Cell(0, 0, 'TRAINING CERTIFICATE', 0, 1, 'C');

$pdf->Ln(15);

$pdf->SetFont('Times', '', 12);
$pdf->SetTextColor(9, 30, 62);
$pdf->Cell(0, 0, 'This is to certify that', 0, 1, 'C');
$pdf->Ln(10);
// Add the name
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', 'BI', 20);
$pdf->Cell(0, 0, $info['fname'], 0, 1, 'C');
$pdf->Ln(10);
$pdf->SetTextColor(9, 30, 62);
$pdf->SetFont('Times', '', 12);
$pdf->Cell(0, 0, 'has successfully undergone a short course training in', 0, 1, 'C');
$pdf->Ln(15);
// Add the course
$pdf->SetFont('Times', 'B', 20);
$pdf->SetTextColor(63, 71, 146);
$pdf->Cell(0, 0,  'IT NETWORKING FUNDAMENTALS ', 0, 1, 'C');
$pdf->Ln(10);
$pdf->SetFont('Times', '', 14);
$pdf->SetTextColor(63, 71, 146);;
$pdf->Cell(0, 0, 'Introduction to Computer Networks', 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, 'Network Types', 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, 'Addressing and Forwarding', 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '',14);
$pdf->Cell(0, 0, 'Subnetting Concepts', 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, 'Network Devices', 0, 1, 'C');
$pdf->SetTextColor(63, 71, 146);
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '',14);
$pdf->Cell(0, 0, 'Signal Concepts', 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '',14);
$pdf->Cell(0, 0, 'Network Concepts', 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '',14);
$pdf->Cell(0, 0, 'Signal Repeaters', 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '',14);
$pdf->Cell(0, 0, 'Network Printing', 0, 1, 'C');
$pdf->Ln(5);
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', '',14);
$pdf->Cell(0, 0, 'Network Software', 0, 1, 'C');
$pdf->Ln(10);
//Add the score
$pdf->SetFont('Times', 'B',14);
$pdf->Cell(0, 0,  'Overall Decision: '.$info['score']. '%', 0, 1, 'C');
$pdf->Ln(15);
// Add the date
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', 'B', 14);
$pdf->Cell(0, 0,  $info['dateAttended'], 0, 1, 'C');
$pdf->Ln(25);
// Add the signatures
//$pdf->SetY(-60);
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, '          ____________________________                    ____________________________', 0, 0, 'L');
//$pdf->Cell(0, -30, '                                      ____________________________', 0, 1, 'R');
$pdf->Ln(5);
$pdf->SetFont('Times', 'B', 14);
$pdf->Cell(0, 12, '                                 Dean                                                                Director', 0, 0, 'L');
//$pdf->Cell(0,12, 'Director', 0, 1, 'R');
$pdf->Ln(10);
$pdf->Cell(0, 9, ' School of Information Science and Technology               Technology Transfer,', 0, 0, 'L');
//$pdf->Cell(0, 8, 'Technology Transfer,', 0, 0, 'R');
$pdf->Ln(8);
$pdf->Cell(0, 8, '                                                                                      Licensing & Commercialization', 0, 0, 'L');
$pdf->Ln(8);
$pdf->Cell(0, 8, '                                                                                                          Center', 0, 0, 'L');
$pdf->Ln(35);
//$pdf->Ln(5);
$pdf->SetTextColor(255, 0, 0);
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, 'HITLC2'.$info['id'], 0, 1, 'R');
$pdf->Ln(10);


$pdf->Output();