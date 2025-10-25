<?php
require_once '../includes/auth.php';
requireLogin();
if (!isAdmin()) exit;

require_once '../includes/db.php';
require_once '../includes/log_utils.php';

$action = $_POST['action'];

if ($action === 'add') {
    $nume = $_POST['nume'];
    $descriere = $_POST['descriere'];
    $durata = $_POST['durata'];
    $ida = $_POST['ida'];

    $stmt = $pdo->prepare("INSERT INTO Serviciu (nume, descriere, durata_estimata, IDA) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nume, $descriere, $durata, $ida]);
    logAdminAction($IDAdmin, $numeAdmin, "Adăugare serviciu: $nume $descriere");

} elseif ($action === 'update') {
    $ids = $_POST['ids'];
    $nume = $_POST['nume'];
    $descriere = $_POST['descriere'];
    $durata = $_POST['durata'];
    $ida = $_POST['ida'];

    $stmt = $pdo->prepare("UPDATE Serviciu SET nume = ?, descriere = ?, durata_estimata = ?, IDA = ? WHERE IDS = ?");
    $stmt->execute([$nume, $descriere, $durata, $ida, $ids]);
    logAdminAction($IDAdmin, $numeAdmin, "Modificare serviciu: $nume $descriere");

} elseif ($action === 'delete') {
    $ids = $_POST['ids'];
    $stmt = $pdo->prepare("DELETE FROM Serviciu WHERE IDS = ?");
    $stmt->execute([$ids]);
    logAdminAction($IDAdmin, $numeAdmin, "Stergere serviciu: $nume $descriere");
}

header("Location: ../views/admin/servicii.php");
exit;
