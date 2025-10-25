<?php
require_once '../includes/auth.php';
requireLogin();

$IDAdmin = $_SESSION['user']['IDC'] ?? null;
$numeAdmin = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));

if (!isAdmin()) exit;

require_once '../includes/db.php';
require_once '../includes/log_utils.php';


$action = $_POST['action'];

if ($action === 'add') {
    $nume = $_POST['nume'];
    $prenume = $_POST['prenume'];
    $functie = $_POST['functie'];
    $ida = $_POST['ida'];

    $stmt = $pdo->prepare("INSERT INTO Angajat (nume, prenume, functie, IDA) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nume, $prenume, $functie, $ida]);
    logAdminAction($IDAdmin, $numeAdmin, "Adăugare angajat: $nume $prenume");

} elseif ($action === 'update') {
    $id = $_POST['idAngajat'];
    $nume = $_POST['nume'];
    $prenume = $_POST['prenume'];
    $functie = $_POST['functie'];
    $ida = $_POST['ida'];

    $stmt = $pdo->prepare("UPDATE Angajat SET nume = ?, prenume = ?, functie = ?, IDA = ? WHERE IDAngajat = ?");
    $stmt->execute([$nume, $prenume, $functie, $ida, $id]);
    logAdminAction($IDAdmin, $numeAdmin, "Modificare angajat: $nume $prenume cu id: $id");

} elseif ($action === 'delete') {
    $id = $_POST['idAngajat'];
    $stmt = $pdo->prepare("DELETE FROM Angajat WHERE IDAngajat = ?");
    $stmt->execute([$id]);
    logAdminAction($IDAdmin, $numeAdmin, "Ștergere angajat cu id: $id");
}

header("Location: ../views/admin/angajati.php");
exit;
