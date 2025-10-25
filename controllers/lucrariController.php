<?php
require_once '../includes/auth.php';
requireLogin();
if (!isAdmin()) exit;

require_once '../includes/db.php';
$action = $_POST['action'];
require_once '../includes/log_utils.php';
$IDAdmin = $_SESSION['user']['IDC'] ?? null;
$numeAdmin = trim(($_SESSION['user']['nume'] ?? '') . ' ' . ($_SESSION['user']['prenume'] ?? ''));


if ($action === 'create_from_programare') {
    $idp = $_POST['idp'];
    $dataInitiala = $_POST['dataInitiala'];
    $dataFinala = $_POST['dataFinala'] ?: null;
    $pret = $_POST['pret'];
    $descriere = $_POST['descriere'];

    // Verifică dacă există deja lucrare pentru programare
    $check = $pdo->prepare("SELECT COUNT(*) FROM Lucrare WHERE IDP = ?");
    $check->execute([$idp]);
    if ($check->fetchColumn() > 0) {
        header("Location: ../views/admin/lucrari.php?error=Lucrare+existentă");
        exit;
    }

    // Obține IDA din Serviciu legat de această programare
    $idaStmt = $pdo->prepare("
        SELECT S.IDA FROM Serviciu S
        JOIN Prog_Serv PS ON S.IDS = PS.IDS
        WHERE PS.IDP = ?
        LIMIT 1
    ");
    $idaStmt->execute([$idp]);
    $ida = $idaStmt->fetchColumn();

    if (!$ida) {
        header("Location: ../views/admin/lucrari.php?error=Atelier+inexistent");
        exit;
    }

    // Inseră lucrare
    $stmt = $pdo->prepare("INSERT INTO Lucrare (IDP, IDA, dataInitiala, dataFinala, pret, descriere)
                           VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$idp, $ida, $dataInitiala, $dataFinala, $pret, $descriere]);

    // Update status programare
    $newStatus = $dataFinala ? 'Finalizat' : 'In lucru';
    $pdo->prepare("UPDATE Programare SET status = ? WHERE IDP = ?")
        ->execute([$newStatus, $idp]);

    header("Location: ../views/admin/lucrari.php");
    logAdminAction($IDAdmin, $numeAdmin, "Creare lucrare pentru programarea: $idp");
    exit;
    
}

if ($action === 'update') {
    $idl = $_POST['idl'];
    $dataInitiala = $_POST['dataInitiala'];
    $dataFinala = $_POST['dataFinala'] ?: null;
    $pret = $_POST['pret'];
    $descriere = $_POST['descriere'];

    $pdo->prepare("UPDATE Lucrare SET dataInitiala = ?, dataFinala = ?, pret = ?, descriere = ? WHERE IDL = ?")
        ->execute([$dataInitiala, $dataFinala, $pret, $descriere, $idl]);

    // Status actualizat
    $idp = $pdo->prepare("SELECT IDP FROM Lucrare WHERE IDL = ?");
    $idp->execute([$idl]);
    $idpVal = $idp->fetchColumn();

    $status = $dataFinala ? 'Finalizat' : 'In lucru';
    $pdo->prepare("UPDATE Programare SET status = ? WHERE IDP = ?")->execute([$status, $idpVal]);

    header("Location: ../views/admin/lucrari.php");
    logAdminAction($IDAdmin, $numeAdmin, "Modificare lucrare: $idl");
    exit;
}

if ($action === 'delete') {
    $idl = $_POST['idl'];
    $pdo->prepare("DELETE FROM Lucrare WHERE IDL = ?")->execute([$idl]);
    header("Location: ../views/admin/lucrari.php");
    logAdminAction($IDAdmin, $numeAdmin, "Stergere lucrare: $idl");
    exit;
}
