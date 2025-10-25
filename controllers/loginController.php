<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once '../includes/db.php';
require_once '../includes/log_utils.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM Client WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && sha1($password) === $user['password']) {

        $_SESSION['user'] = [
            'IDC' => $user['IDC'],
            'username' => $user['username'],
            'tipUtilizator' => $user['tipUtilizator']
        ];

        if ($user['tipUtilizator'] === 'Admin') {
            header("Location: ../views/dashboard_admin.php");
            $_SESSION['user'] = $user;
            $numeComplet = $user['nume'] . ' ' . $user['prenume'];
            logAdminAction($user['IDC'], $numeComplet, 'Autentificare');
        } else {
            $_SESSION['user'] = $user;
            $numeComplet = $user['nume'] . ' ' . $user['prenume'];
            logClientAction($user['IDC'], $numeComplet, 'Autentificare');
            header("Location: ../views/dashboard_client.php");
            exit;
        }
        exit;
    } else {
        header("Location: ../views/login.php?error=Date+invalide");
        exit;
    }
}
?>
