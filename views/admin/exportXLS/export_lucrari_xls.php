<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../../includes/log_utils.php';
require_once '../../../includes/db.php';
require_once '../../../includes/libraries/xlsxwriter/xlsxwriter.class.php'; 
require_once '../../../includes/auth.php';

requireLogin();
if (!isAdmin()) exit;
header('Content-Disposition: attachment; filename="lucrari.xlsx"');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

$writer = new XLSXWriter();
$writer->writeSheetHeader('Lucrări', [
    'IDL' => 'integer',
    'Nume client' => 'string',
    'Telefon' => 'string',
    'Vehicul' => 'string',
    'Dată început' => 'string',
    'Dată finală' => 'string',
    'Preț' => 'string',
    'Descriere' => 'string',
    'Atelier' => 'string'
]);

$stmt = $pdo->query("
    SELECT L.IDL, L.dataInitiala, L.dataFinala, L.pret, L.descriere,
           C.nume AS nume_client, C.prenume, C.telefon,
           V.marca, V.model, V.nrInmatriculare,
           A.nume AS atelier
    FROM Lucrare L
    JOIN Programare P ON L.IDP = P.IDP
    JOIN Client C ON P.IDC = C.IDC
    JOIN Vehicul V ON P.IDV = V.IDV
    JOIN Atelier A ON L.IDA = A.IDA
    ORDER BY L.dataInitiala DESC
");
$count=0;
foreach ($stmt as $row) {
    $writer->writeSheetRow('Lucrări', [
        $row['IDL'],
        $row['nume_client'] . ' ' . $row['prenume'],
        $row['telefon'],
        $row['marca'] . ' ' . $row['model'] . ' (' . $row['nrInmatriculare'] . ')',
        date('d.m.Y H:i', strtotime($row['dataInitiala'])),
        $row['dataFinala'] ? date('d.m.Y H:i', strtotime($row['dataFinala'])) : '',
        number_format($row['pret'], 2) . ' RON',
        $row['descriere'],
        $row['atelier']
    ]);
    $count++;
}

$ida = $_SESSION['user']['IDC'] ?? null;
$nume = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));
logAdminAction($ida, $nume, "Export lucrări XLSX ($count înregistrări)");

echo $writer->writeToString();
exit;
