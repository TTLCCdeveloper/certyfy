<?php
require_once('fpdf.php');

$dbHost = 'localhost';
$dbName = 'certificates';
$dbUser = 'root';
$dbPass = '';

try {
    // Create a new database connection
    $conn = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);

    // Fetch the last certificate information
    $stmt = $conn->query('SELECT * FROM info ORDER BY id DESC LIMIT 1');
    $info = $stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch AC modules
    $stmt = $conn->query('SELECT * FROM ac ORDER BY id DESC LIMIT 1');
    $ac = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$info || !$ac) {
        die("Missing data — check tables 'info' or 'ac'.");
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// EXTEND FPDF
class PDF extends FPDF {
    private $watermark;

    public function setWatermark($text) {
        $this->watermark = $text;
    }

    public function Header() {
        $this->SetFont('Times', 'B', 5.5);
        $this->SetTextColor(200, 200, 200);

        $x = 3;
        $y = 4;
        $spacing = 3;

        while ($y < $this->h) {
            $this->Text($x, $y, $this->watermark);
            $y += $spacing;
        }
    }
}

// Create a new PDF object
$pdf = new PDF();
$pdf->setWatermark('Harare Institute of Technology Technology Transfer, Licensing and Commercialization Center');

$pdf->AddPage();

$pdf->SetTextColor(0, 0, 0);

// Add the logo
$pdf->Image('logo.png', 80, 20, 60, 0, 'PNG');

$pdf->SetTextColor(63, 71, 146);

$y = 60;
$pdf->SetY($y);

// CERTIFICATE TITLE
$pdf->SetFont('Times', 'B', 24);
$pdf->Cell(0, 0, 'SHORT COURSE', 0, 1, 'C');

$pdf->Ln(14);
$pdf->SetFont('Times', 'B', 20);
$pdf->SetTextColor(250 , 198, 71);
$pdf->Cell(0, 0, 'TRAINING CERTIFICATE', 0, 1, 'C');

$pdf->Ln(15);
$pdf->SetFont('Times', '', 12);
$pdf->SetTextColor(9, 30, 62);
$pdf->Cell(0, 0, 'This is to certify that', 0, 1, 'C');

$pdf->Ln(10);

// NAME
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', 'BI', 20);
$pdf->Cell(0, 0, $info['fname'], 0, 1, 'C');

$pdf->Ln(10);
$pdf->SetTextColor(9, 30, 62);
$pdf->SetFont('Times', '', 12);
$pdf->Cell(0, 0, 'has successfully undergone training in', 0, 1, 'C');

$pdf->Ln(15);

// COURSE NAME
$pdf->SetFont('Times', 'B', 20);
$pdf->SetTextColor(63, 71, 146);
$pdf->Cell(0, 0, 'AC DRIVES', 0, 1, 'C');

$pdf->Ln(15);

// MODULES
$pdf->SetFont('Times', '', 14);
$pdf->SetTextColor(63, 71, 146);

$pdf->Cell(0, 0, $ac['module1'], 0, 1, 'C'); $pdf->Ln(5);
$pdf->Cell(0, 0, $ac['module2'], 0, 1, 'C'); $pdf->Ln(5);
$pdf->Cell(0, 0, $ac['module3'], 0, 1, 'C'); $pdf->Ln(5);
$pdf->Cell(0, 0, $ac['module4'], 0, 1, 'C'); $pdf->Ln(5);
$pdf->Cell(0, 0, $ac['module5'], 0, 1, 'C'); $pdf->Ln(5);
$pdf->Cell(0, 0, $ac['module6'], 0, 1, 'C'); $pdf->Ln(10);

// SCORE
$pdf->SetFont('Times', 'B', 14);
$pdf->Cell(0, 0, 'Overall Decision: ' . $info['score'] . '%', 0, 1, 'C');

$pdf->Ln(15);

// DATE
$pdf->SetTextColor(63, 71, 146);
$pdf->SetFont('Times', 'B', 14);
$pdf->Cell(0, 0, $info['dateAttended'], 0, 1, 'C');

$pdf->Ln(25);

// SIGNATURE SECTION
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, '          ____________________________                    ____________________________', 0, 0, 'L');
$pdf->Ln(5);
$pdf->SetFont('Times', 'B', 14);
$pdf->Cell(0, 12, '                    Vice Chancellor                                                          Director', 0, 0, 'L');

$pdf->Ln(10);
$pdf->Cell(0, 8, '      Harare Institute of Technology                                      Technology Transfer,', 0, 0, 'L');
$pdf->Ln(8);
$pdf->Cell(0, 8, '                                                                                        Licensing & Commercialization', 0, 0, 'L');
$pdf->Ln(8);
$pdf->Cell(0, 8, '                                                                                                         Center', 0, 0, 'L');

$pdf->Ln(35);

// CERTIFICATE NUMBER
$pdf->SetTextColor(255, 0, 0);
$pdf->SetFont('Times', '', 14);
$pdf->Cell(0, 0, 'HITLC2' . $info['id'], 0, 1, 'R');

ob_clean();  // IMPORTANT FIX
$pdf->Output('D');
exit;