<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/log_utils.php';

requireLogin();
$IDAdmin = $_SESSION['user']['IDC'] ?? null;
$numeAdmin = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));
if (!isAdmin()) exit;
$action = $_POST['action'];

if ($action === 'add') {
    $idc = $_POST['idc'];
    $idv = $_POST['idv'];
    $ids = $_POST['ids'];
    $dataProg = $_POST['dataProg'];

    // Inserăm în Programare
    $stmt = $pdo->prepare("INSERT INTO Programare (IDC, IDV, dataProg) VALUES (?, ?, ?)");
    $stmt->execute([$idc, $idv, $dataProg]);

    $idp = $pdo->lastInsertId();

    // Legăm serviciul de programare în Prog_Serv
    $link = $pdo->prepare("INSERT INTO Prog_Serv (IDP, IDS) VALUES (?, ?)");
    $link->execute([$idp, $ids]);
    logAdminAction($IDAdmin, $numeAdmin, "Adăugare programare: $idp");

} elseif ($action === 'update') {
    $idp = $_POST['idp'];
    $dataProg = $_POST['dataProg'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE Programare SET dataProg = ?, status = ? WHERE IDP = ?");
    $stmt->execute([$dataProg, $status, $idp]);
    logAdminAction($IDAdmin, $numeAdmin, "Modificare programare ID $idp");

} elseif ($action === 'delete') {
    $idp = $_POST['idp'];

    // Ștergem din Prog_Serv
    $pdo->prepare("DELETE FROM Prog_Serv WHERE IDP = ?")->execute([$idp]);

    // Ștergem programarea
    $pdo->prepare("DELETE FROM Programare WHERE IDP = ?")->execute([$idp]);
    logAdminAction($IDAdmin, $numeAdmin, "Ștergere programare ID $idp");
}

header("Location: ../views/admin/programari.php");
exit;
