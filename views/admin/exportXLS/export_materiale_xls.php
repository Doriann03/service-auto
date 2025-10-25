<?php
require_once '../../../includes/log_utils.php';
require_once '../../../includes/db.php';
require_once '../../../includes/libraries/xlsxwriter/xlsxwriter.class.php'; 
require_once '../../../includes/auth.php';
requireLogin();
if (!isAdmin()) exit;

header('Content-Disposition: attachment; filename="materiale.xlsx"');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

$writer = new XLSXWriter();
$writer->writeSheetHeader('Materiale', [
    'IDMat' => 'integer',
    'IDS' => 'integer',
    'Denumire' => 'string',
    'Preț' => 'number',
    'Cantitate' => 'number'
]);

$stmt = $pdo->query("SELECT * FROM MaterialePiese ORDER BY IDMat");
$count = 0;
foreach ($stmt as $row) {
    $writer->writeSheetRow('Materiale', [
        $row['IDMat'],
        $row['IDS'],
        $row['denumire'],
        $row['pret'],
        $row['cantitate']
    ]);
    $count++;
}

$ida = $_SESSION['user']['IDC'] ?? null;
$nume = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));
logAdminAction($ida, $nume, "Export materiale/piese XLSX ($count înregistrări)");

echo $writer->writeToString();
exit;
