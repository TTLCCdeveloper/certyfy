<?php
// Bulk upload handler supporting Excel (.xlsx/.xls) via PhpSpreadsheet.
// Usage: upload an Excel with columns: fname,dateAttended,score (header row optional).

// Basic UI + processing in one file for simplicity.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // check upload
    if (!isset($_FILES['upload']) || $_FILES['upload']['error'] !== UPLOAD_ERR_OK) {
        $error = 'File upload failed.';
    } else {
        $tmp = $_FILES['upload']['tmp_name'];
        $name = $_FILES['upload']['name'];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        // load PhpSpreadsheet if available
        $haveSpreadsheet = false;
        if (file_exists(__DIR__ . '/vendor/autoload.php')) {
            require_once __DIR__ . '/vendor/autoload.php';
            if (class_exists('\PhpOffice\PhpSpreadsheet\IOFactory')) $haveSpreadsheet = true;
        }

        if (!in_array($ext, ['xlsx','xls','csv'])) {
            $error = 'Unsupported file type. Use .xlsx, .xls or .csv';
        } elseif (($ext === 'xlsx' || $ext === 'xls') && !$haveSpreadsheet) {
            $error = 'PhpSpreadsheet not found. Run: composer require phpoffice/phpspreadsheet';
        } else {
            // parse file into $rows array
            $rows = [];
            if ($ext === 'csv') {
                if (($h = fopen($tmp, 'r')) !== false) {
                    while (($data = fgetcsv($h)) !== false) {
                        $rows[] = $data;
                    }
                    fclose($h);
                }
            } else {
                // excel parsing
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($tmp);
                $sheet = $spreadsheet->getActiveSheet();
                foreach ($sheet->getRowIterator() as $r) {
                    $cellIterator = $r->getCellIterator();
                    $cellIterator->setIterateOnlyExistingCells(false);
                    $row = [];
                    foreach ($cellIterator as $cell) { $row[] = trim((string)$cell->getValue()); }
                    $rows[] = $row;
                }
            }

            // normalize rows: accept header row with names
            // Expect columns: fname,dateAttended,score (or at least fname,dateAttended)
            if (count($rows) === 0) {
                $error = 'No rows found in file.';
            } else {
                // If first row contains non-name values but header-like strings, detect
                $header = array_map('strtolower', array_map('trim', $rows[0]));
                $hasHeader = (in_array('fname', $header) || in_array('name', $header));
                $start = $hasHeader ? 1 : 0;

                // DB connection
                $dbHost = 'localhost'; $dbName = 'certificates'; $dbUser = 'root'; $dbPass = '';
                $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);
                $insert = $pdo->prepare('INSERT INTO info (fname, dateAttended, score) VALUES (:fname, :dateAttended, :score)');

                $generated = [];
                require_once __DIR__ . '/generate_solar_cert.php';

                for ($i = $start; $i < count($rows); $i++) {
                    $r = $rows[$i];
                    // map by header if present
                    if ($hasHeader) {
                        $map = array_combine($header, $r + array_fill(0, max(0, count($header)-count($r)), ''));
                        $fname = $map['fname'] ?? ($map['name'] ?? '');
                        $date = $map['dateattended'] ?? ($map['date'] ?? '');
                        $score = $map['score'] ?? '';
                    } else {
                        $fname = $r[0] ?? '';
                        $date = $r[1] ?? '';
                        $score = $r[2] ?? '';
                    }

                    if (empty($fname) || empty($date)) continue; // skip invalid row

                    $insert->execute([':fname'=>$fname, ':dateAttended'=>$date, ':score'=>$score]);
                    $id = $pdo->lastInsertId();

                    // fetch solar modules
                    $stmt = $pdo->query('SELECT * FROM solar ORDER BY id DESC LIMIT 1');
                    $solar = $stmt->fetch(PDO::FETCH_ASSOC);

                    $infoRow = ['id'=>$id, 'fname'=>$fname, 'dateAttended'=>$date, 'score'=>$score];
                    $outPath = __DIR__ . '/med_cert_pdfs/solar_'.$id.'.pdf';
                    generate_solar_cert($infoRow, $solar ?: [], $outPath);
                    $generated[] = $outPath;
                }

                if (count($generated) === 0) $error = 'No valid rows processed.';
                else $success = 'Generated '.count($generated).' certificates. See list below.';
                $result_files = $generated;
            }
        }
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Bulk Upload - Solar Certificates</title>
    <style>body{font-family:Arial;max-width:800px;margin:20px} input[type=file]{display:block;margin:10px 0}</style>
    </head>
<body>
<h2>Bulk Upload - Solar Certificates (.xlsx/.xls/.csv)</h2>
<p>Upload an Excel file with columns: <strong>fname</strong>, <strong>dateAttended</strong>, <strong>score</strong> (header row optional). Example: <em>John Doe,2025-12-01,85</em></p>
<?php if (!empty($error)) echo '<p style="color:red">'.htmlspecialchars($error).'</p>'; ?>
<?php if (!empty($success)) echo '<p style="color:green">'.htmlspecialchars($success).'</p>'; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Select Excel/CSV file:</label>
    <input type="file" name="upload" accept=".xlsx,.xls,.csv" required />
    <button type="submit">Upload & Generate</button>
</form>

<?php if (!empty($result_files)) { echo '<h3>Generated files</h3><ul>'; foreach ($result_files as $f) { echo '<li><a href="'.basename($f).'">'.basename($f).'</a></li>'; } echo '</ul>'; } ?>

<?php if (!file_exists(__DIR__.'/vendor/autoload.php')) { ?>
<hr>
<p>To enable native Excel (.xlsx) parsing install PhpSpreadsheet in the project root:</p>
<pre>composer require phpoffice/phpspreadsheet</pre>
<?php } ?>

</body>
</html>
