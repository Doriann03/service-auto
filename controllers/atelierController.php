<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/log_utils.php';

requireLogin();
if (!isAdmin()) exit;
$IDAdmin = $_SESSION['user']['IDC'] ?? null;
$numeAdmin = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));


$action = $_POST['action'];

if ($action === 'add') {
    $nume = $_POST['nume'];
    $adresa = $_POST['adresa'];
    $stmt = $pdo->prepare("INSERT INTO Atelier (nume, adresa) VALUES (?, ?)");
    $stmt->execute([$nume, $adresa]);
    logAdminAction($IDAdmin, $numeAdmin, "Adăugare atelier: $nume la adresa: $adresa");

} elseif ($action === 'update') {
    $ida = $_POST['ida'];
    $nume = $_POST['nume'];
    $adresa = $_POST['adresa'];
    $stmt = $pdo->prepare("UPDATE Atelier SET nume = ?, adresa = ? WHERE IDA = ?");
    $stmt->execute([$nume, $adresa, $ida]);
    logAdminAction($IDAdmin, $numeAdmin, "Modificare atelier: $nume cu id: $ida");

} elseif ($action === 'delete') {
    $ida = $_POST['ida'];
    $stmt = $pdo->prepare("DELETE FROM Atelier WHERE IDA = ?");
    $stmt->execute([$ida]);
    logAdminAction($IDAdmin, $numeAdmin, "Ștergere atelier: $nume cu id: $ida");
}

header("Location: ../views/admin/ateliere.php");
exit;
