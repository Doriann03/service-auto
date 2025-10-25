<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../includes/auth.php';
require_once '../includes/log_utils.php';
require_once '../includes/db.php';

requireLogin();
$IDAdmin = $_SESSION['user']['IDC'] ?? null;
$numeAdmin = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));

if (!isAdmin()) exit;

$action = $_POST['action'];

if ($action === 'add') {
    $nume = $_POST['nume'];
    $prenume = $_POST['prenume'];
    $telefon = $_POST['telefon'] ?: null;
    $email = $_POST['email'] ?: null;
    $username = $_POST['username'];
    $password = $_POST['password'];
    $tip = $_POST['tipUtilizator'];
    

    // Hash parola
    $hash = sha1($password); // sau password_hash dacă vrei mai sigur

    $stmt = $pdo->prepare("INSERT INTO Client (nume, prenume, telefon, email, username, password, tipUtilizator)
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nume, $prenume, $telefon, $email, $username, $hash, $tip]);
    logAdminAction($IDAdmin, $numeAdmin, "Adăugare client: $nume $prenume");

} elseif ($action === 'update') {
    $idc = $_POST['idc'];
    $nume = $_POST['nume'];
    $prenume = $_POST['prenume'];
    $telefon = $_POST['telefon'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $tip = $_POST['tipUtilizator'];

    $stmt = $pdo->prepare("UPDATE Client SET nume=?, prenume=?, telefon=?, email=?, username=?, tipUtilizator=?
                           WHERE IDC=?");
    $stmt->execute([$nume, $prenume, $telefon, $email, $username, $tip, $idc]);
    logAdminAction($IDAdmin, $numeAdmin, "Modificare client ID $idc");

} elseif ($action === 'delete') {
    $idc = $_POST['idc'];
    $stmt = $pdo->prepare("DELETE FROM Client WHERE IDC = ?");
    $stmt->execute([$idc]);
    logAdminAction($IDAdmin, $numeAdmin, "Ștergere client ID $idc");
}

header("Location: ../views/admin/clienti.php");
exit;
