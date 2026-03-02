<?php
require_once('fpdf.php');

function generate_solar_cert(array $info, array $solar, string $outPath)
{
    $pdf = new FPDF();

    // minimal watermark support consistent with other certs
    if (!empty($info)) {
        $pdf = new class extends FPDF {
            public $watermark = '';
            public function setWatermark($text) { $this->watermark = $text; }
            public function Header() {
                if (!empty($this->watermark)) {
                    $this->SetFont('Times', 'B', 5.5);
                    $this->SetTextColor(200, 200, 200);
                    $x = 3; $y = 4; $spacing = 3;
                    while ($y < $this->h) { $this->Text($x, $y, $this->watermark); $y += $spacing; }
                }
            }
        };
        $pdf->setWatermark('Harare Institute of Technology Technology Transfer, Licensing and Commercialization Center');
    }

    $pdf->AddPage();

    $pdf->SetTextColor(0, 0, 0);
    $pdf->Image('logo.png', 80, 20, 60, 0, 'PNG');
    $pdf->SetTextColor(63, 71, 146);
    $y = 60; $pdf->SetY($y);

    $pdf->Ln(10);
    $pdf->SetFont('Times', 'B', 20);
    $pdf->SetTextColor(63, 71, 146);
    $pdf->Cell(0, 0, '  TRAINING CERTIFICATE', 0, 1, 'C');
    $pdf->Ln(15);
    $pdf->SetFont('Times', '', 12);
    $pdf->SetTextColor(9, 30, 62);
    $pdf->Cell(0, 0, 'This is to certify that', 0, 1, 'C');
    $pdf->Ln(10);

    $pdf->SetTextColor(63, 71, 146);
    $pdf->SetFont('Times', 'BI', 20);
    $pdf->Cell(0, 0, $info['fname'] ?? '', 0, 1, 'C');
    $pdf->Ln(10);

    $pdf->SetTextColor(9, 30, 62);
    $pdf->SetFont('Times', '', 12);
    $pdf->Cell(0, 0, 'has successfully undergone a short course training in', 0, 1, 'C');
    $pdf->Ln(15);

    $pdf->SetFont('Times', 'B', 20);
    $pdf->SetTextColor(63, 71, 146);
    $pdf->Cell(0, 0,  'SOLAR PHOTOVOLTAICS SYSTEMS ', 0, 1, 'C');
    $pdf->Ln(20);

    $pdf->SetFont('Times', '', 14);
    $pdf->SetTextColor(63, 71, 146);
    if (!empty($solar['module1'])) $pdf->Cell(0, 0, $solar['module1'], 0, 1, 'C'); $pdf->Ln(5);
    if (!empty($solar['module2'])) $pdf->Cell(0, 0, $solar['module2'], 0, 1, 'C'); $pdf->Ln(5);
    if (!empty($solar['module3'])) $pdf->Cell(0, 0, $solar['module3'], 0, 1, 'C'); $pdf->Ln(5);
    if (!empty($solar['module4'])) $pdf->Cell(0, 0, $solar['module4'], 0, 1, 'C'); $pdf->Ln(5);
    if (!empty($solar['module5'])) $pdf->Cell(0, 0, $solar['module5'], 0, 1, 'C'); $pdf->Ln(10);

    $pdf->SetFont('Times', 'B',14);
    $pdf->Cell(0, 0,  'Overall Decision: '.($info['score'] ?? ''). '%', 0, 1, 'C');
    $pdf->Ln(15);

    $pdf->SetTextColor(63, 71, 146);
    $pdf->SetFont('Times', 'B', 14);
    $pdf->Cell(0, 0,  $info['dateAttended'] ?? '', 0, 1, 'C');
    $pdf->Ln(25);

    $pdf->SetFont('Times', '', 14);
    $pdf->Cell(0, 0, '          ____________________________                    ____________________________', 0, 0, 'L');
    $pdf->Ln(5);
    $pdf->SetFont('Times', 'B', 14);
    $pdf->Cell(0, 12, '                                 Dean                                                                Director', 0, 0, 'L');
    $pdf->Ln(10);
    $pdf->Cell(0, 8, '     School of Engineering and Technology                        Technology Transfer,', 0, 0, 'L');
    $pdf->Ln(8);
    $pdf->Cell(0, 8, '                                                                                        Licensing & Commercialization', 0, 0, 'L');
    $pdf->Ln(8);
    $pdf->Cell(0, 8, '                                                                                                         Center', 0, 0, 'L');
    $pdf->Ln(20);

    // ensure target directory exists
    $dir = dirname($outPath);
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $pdf->SetTextColor(255, 0, 0);
    $pdf->SetFont('Times', '', 14);
    $pdf->Cell(0, 0, 'HITLC2'.$info['id'], 0, 1, 'R');

    // Save to file
    $pdf->Output('F', $outPath);
}

// If called directly for testing, accept GET id and save to med_cert_pdfs
if (PHP_SAPI !== 'cli' && isset($_GET['test']) && $_GET['test'] == '1') {
    // simple test harness — expects query params fname,id
    $info = [ 'fname'=>($_GET['fname'] ?? 'Test'), 'dateAttended'=>date('Y-m-d'), 'score'=>'', 'id'=>($_GET['id'] ?? 0) ];
    $solar = [ 'module1'=>'Module A', 'module2'=>'Module B' ];
    $out = __DIR__ . '/med_cert_pdfs/solar_test_'.$info['id'].'.pdf';
    generate_solar_cert($info, $solar, $out);
    echo "Saved: $out";
}

?>
