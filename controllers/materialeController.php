<?php
require_once '../includes/auth.php';
require_once '../includes/log_utils.php';
require_once '../includes/db.php';

requireLogin();
$IDAdmin = $_SESSION['user']['IDC'] ?? null;
$numeAdmin = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));

if (!isAdmin()) exit;

$action = $_POST['action'];

if ($action === 'add') {
    $denumire = $_POST['denumire'];
    $pret = $_POST['pret'];
    $cantitate = $_POST['cantitate'] ?: 1;
    $ids = $_POST['ids'];

    $stmt = $pdo->prepare("INSERT INTO MaterialePiese (IDS, denumire, pret, cantitate) VALUES (?, ?, ?, ?)");
    $stmt->execute([$ids, $denumire, $pret, $cantitate]);
    logAdminAction($IDAdmin, $numeAdmin, "Adăugare materiale/piese: $denumire");

} elseif ($action === 'update') {
    $idmat = $_POST['idmat'];
    $denumire = $_POST['denumire'];
    $pret = $_POST['pret'];
    $cantitate = $_POST['cantitate'];

    $stmt = $pdo->prepare("UPDATE MaterialePiese SET denumire = ?, pret = ?, cantitate = ? WHERE IDMat = ?");
    $stmt->execute([$denumire, $pret, $cantitate, $idmat]);
    logAdminAction($IDAdmin, $numeAdmin, "Modificare materiale/piese: $denumire cu id: $idmat");

} elseif ($action === 'delete') {
    $idmat = $_POST['idmat'];

    $stmt = $pdo->prepare("DELETE FROM MaterialePiese WHERE IDMat = ?");
    $stmt->execute([$idmat]);
    logAdminAction($IDAdmin, $numeAdmin, "Ștergere materiale/piese cu id: $idmat");
}

header("Location: ../views/admin/materiale.php");
exit;
