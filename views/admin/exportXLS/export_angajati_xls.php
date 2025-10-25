<?php
require_once '../../../includes/log_utils.php';
require_once '../../../includes/db.php';
require_once '../../../includes/libraries/xlsxwriter/xlsxwriter.class.php'; 
require_once '../../../includes/auth.php';

header('Content-Disposition: attachment; filename="angajati.xlsx"');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

$writer = new XLSXWriter();
$writer->writeSheetHeader('Angajați', [
    'IDAngajat' => 'integer',
    'Nume' => 'string',
    'Prenume' => 'string',
    'Funcție' => 'string',
    'IDA' => 'integer'
]);

$stmt = $pdo->query("SELECT * FROM Angajat ORDER BY IDAngajat");
$count = 0;
foreach ($stmt as $row) {
    $writer->writeSheetRow('Angajați', [
        $row['IDAngajat'],
        $row['nume'],
        $row['prenume'],
        $row['functie'],
        $row['IDA']
    ]);
    $count++;
}

$ida = $_SESSION['user']['IDC'] ?? null;
$nume = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));
logAdminAction($ida, $nume, "Export angajați XLSX ($count înregistrări)");

echo $writer->writeToString();
exit;
