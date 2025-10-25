<?php
require_once '../includes/auth.php';
require_once '../includes/log_utils.php';
require_once '../includes/db.php';
requireLogin();
if (!isAdmin()) exit;

$IDAdmin = $_SESSION['user']['id'] ?? null;
$numeAdmin = ($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? '');
$action = $_POST['action'];

if ($action === 'add') {
    $stmt = $pdo->prepare("INSERT INTO Vehicul (marca, model, tip, motor, nrInmatriculare, serieSasiu) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['marca'], $_POST['model'], $_POST['tip'],
        $_POST['motor'], $_POST['nrInmatriculare'], $_POST['serieSasiu']
    ]);
    logAdminAction($IDAdmin, $numeAdmin, "Adăugare vehicul: {$_POST['marca']} {$_POST['model']} ({$_POST['nrInmatriculare']})");

} elseif ($action === 'update') {
    $stmt = $pdo->prepare("UPDATE Vehicul SET marca=?, model=?, tip=?, motor=?, nrInmatriculare=?, serieSasiu=? WHERE IDV=?");
    $stmt->execute([
        $_POST['marca'], $_POST['model'], $_POST['tip'],
        $_POST['motor'], $_POST['nrInmatriculare'], $_POST['serieSasiu'], $_POST['idv']
    ]);
    logAdminAction($IDAdmin, $numeAdmin, "Modificare vehicul IDV {$_POST['idv']}");

} elseif ($action === 'delete') {
    $stmt = $pdo->prepare("DELETE FROM Vehicul WHERE IDV = ?");
    $stmt->execute([$_POST['idv']]);
    logAdminAction($IDAdmin, $numeAdmin, "Ștergere vehicul IDV {$_POST['idv']}");
}

header("Location: ../views/admin/vehicule.php");
exit;
