<?php
require_once '../../../includes/log_utils.php';
require_once '../../../includes/db.php';
require_once '../../../includes/libraries/xlsxwriter/xlsxwriter.class.php'; 
require_once '../../../includes/auth.php';
requireLogin();
if (!isAdmin()) exit;

header('Content-Disposition: attachment; filename="servicii.xlsx"');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

$writer = new XLSXWriter();
$writer->writeSheetHeader('Servicii', [
    'IDS' => 'integer',
    'Nume' => 'string',
    'Descriere' => 'string',
    'Durată estimată' => 'integer',
    'IDA' => 'integer'
]);

$stmt = $pdo->query("SELECT * FROM Serviciu ORDER BY IDS");
$count = 0;
foreach ($stmt as $row) {
    $writer->writeSheetRow('Servicii', [
        $row['IDS'],
        $row['nume'],
        $row['descriere'],
        $row['durata_estimata'],
        $row['IDA']
    ]);
    $count++;
}

$ida = $_SESSION['user']['IDC'] ?? null;
$nume = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));
logAdminAction($ida, $nume, "Export servicii XLSX ($count înregistrări)");

echo $writer->writeToString();
exit;
