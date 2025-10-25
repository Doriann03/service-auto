<?php
require_once '../../../includes/log_utils.php';
require_once '../../../includes/db.php';
require_once '../../../includes/libraries/xlsxwriter/xlsxwriter.class.php'; 
require_once '../../../includes/auth.php';

requireLogin();
if (!isAdmin()) exit;

header('Content-Disposition: attachment; filename="ateliere.xlsx"');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

$writer = new XLSXWriter();
$writer->writeSheetHeader('Ateliere', [
    'IDA' => 'integer',
    'Nume' => 'string',
    'Adresă' => 'string'
]);
$count=0;
$stmt = $pdo->query("SELECT * FROM Atelier ORDER BY IDA");
foreach ($stmt as $a) {
    $writer->writeSheetRow('Ateliere', [
        $a['IDA'],
        $a['nume'],
        $a['adresa']
    ]);
    $count++;
}

$ida = $_SESSION['user']['IDC'] ?? null;
$nume = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));
logAdminAction($ida, $nume, "Export ateliere XLSX ($count înregistrări)");

echo $writer->writeToString();
exit;
