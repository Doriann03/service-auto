<?php
require_once '../../../includes/log_utils.php';
require_once '../../../includes/db.php';
require_once '../../../includes/libraries/xlsxwriter/xlsxwriter.class.php'; 
require_once '../../../includes/auth.php';
requireLogin();
if (!isAdmin()) exit;

header('Content-Disposition: attachment; filename="clienti.xlsx"');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

$writer = new XLSXWriter();
$writer->writeSheetHeader('Clienți', [
    'IDC' => 'integer',
    'Nume' => 'string',
    'Prenume' => 'string',
    'Telefon' => 'string',
    'Email' => 'string',
    'Username' => 'string',
    'Tip Utilizator' => 'string'
]);

$stmt = $pdo->query("SELECT * FROM Client ORDER BY IDC");
$count = 0;
foreach ($stmt as $row) {
    $writer->writeSheetRow('Clienți', [
        $row['IDC'],
        $row['nume'],
        $row['prenume'],
        $row['telefon'],
        $row['email'],
        $row['username'],
        $row['tipUtilizator']
    ]);
    $count++;
}

//  Logarea se face DUPĂ completarea fișierului, dar ÎNAINTE de `echo`
$ida = $_SESSION['user']['IDC'] ?? null;
$nume = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));
logAdminAction($ida, $nume, "Export clienți XLSX ($count înregistrări)");

echo $writer->writeToString();
exit;

