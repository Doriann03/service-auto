<?php
require_once 'includes/db.php';
require_once 'includes/log_utils.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

// ✅ Salvăm datele din sesiune înainte de a o goli
if (isset($_SESSION['user']) && $_SESSION['user']['tipUtilizator'] === 'Client') {
    $idc = $_SESSION['user']['IDC'];
    $nume = $_SESSION['user']['nume'] . ' ' . $_SESSION['user']['prenume'];
    logClientAction($idc, $nume, 'Delogare');
}

if (isset($_SESSION['user']) && $_SESSION['user']['tipUtilizator'] === 'Admin') {
    $IDAdmin = $_SESSION['user']['IDC'];
    $numeA = $_SESSION['user']['nume'] . ' ' . $_SESSION['user']['prenume'];
    logAdminAction($IDAdmin, $numeA, 'Delogare');
}
/*
$_SESSION['user'] = $user;
$numeComplet = $user['nume'] . ' ' . $user['prenume'];
logAdminAction($user['IDC'], $numeComplet, 'Autentificare');
*/

session_unset();       // Golește variabilele de sesiune
session_destroy();     // Distruge sesiunea

header("Location: views/login.php");
exit;

