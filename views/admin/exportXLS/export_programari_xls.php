<?php
require_once '../../../includes/log_utils.php';
require_once '../../../includes/db.php';
require_once '../../../includes/libraries/xlsxwriter/xlsxwriter.class.php'; 
require_once '../../../includes/auth.php';
requireLogin();
if (!isAdmin()) exit;

header('Content-Disposition: attachment; filename="programari.xlsx"');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

$writer = new XLSXWriter();
$writer->writeSheetHeader('Programări', [
    'Dată programare' => 'string',
    'Client' => 'string',
    'Vehicul' => 'string',
    'Serviciu' => 'string',
    'Status' => 'string'
]);

$stmt = $pdo->query("
    SELECT P.dataProg, C.nume, C.prenume,
           V.marca, V.model, V.nrInmatriculare,
           S.nume AS serviciu, P.status
    FROM Programare P
    JOIN Client C ON P.IDC = C.IDC
    JOIN Vehicul V ON P.IDV = V.IDV
    JOIN Prog_Serv PS ON P.IDP = PS.IDP
    JOIN Serviciu S ON PS.IDS = S.IDS
    ORDER BY P.dataProg DESC
");

$count = 0;
foreach ($stmt as $row) {
    $writer->writeSheetRow('Programări', [
        date('d.m.Y H:i', strtotime($row['dataProg'])),
        $row['nume'] . ' ' . $row['prenume'],
        $row['marca'] . ' ' . $row['model'] . ' (' . $row['nrInmatriculare'] . ')',
        $row['serviciu'],
        $row['status']
    ]);
    $count++;
}

// Logging acțiune export
$ida = $_SESSION['user']['IDC'] ?? null;
$nume = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));
logAdminAction($ida, $nume, "Export programari XLSX ($count înregistrări)");

echo $writer->writeToString();
exit;
