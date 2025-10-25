<?php
require_once '../../../includes/db.php';
require_once '../../../includes/libraries/xlsxwriter/xlsxwriter.class.php';
require_once '../../../includes/auth.php';
require_once '../../../includes/log_utils.php';
requireLogin();
if (!isAdmin()) exit;

header('Content-Disposition: attachment; filename="vehicule.xlsx"');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

$writer = new XLSXWriter();
$writer->writeSheetHeader('Vehicule', [
    'IDV' => 'integer',
    'Marcă' => 'string',
    'Model' => 'string',
    'Tip' => 'string',
    'Motor' => 'string',
    'Nr. Înmatriculare' => 'string',
    'Serie Șasiu' => 'string'
]);

$stmt = $pdo->query("SELECT * FROM Vehicul ORDER BY IDV");
$count =0;
foreach ($stmt as $row) {
    $writer->writeSheetRow('Vehicule', [
        $row['IDV'],
        $row['marca'],
        $row['model'],
        $row['tip'],
        $row['motor'],
        $row['nrInmatriculare'],
        $row['serieSasiu'],
    ]);
    $count++;
}

$ida = $_SESSION['user']['IDC'] ?? null;
$nume = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));
logAdminAction($ida, $nume, "Export vehicule XLSX ($count înregistrări)");;

echo $writer->writeToString();
exit;
