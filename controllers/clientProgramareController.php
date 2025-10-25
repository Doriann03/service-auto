<?php
require_once '../includes/auth.php';
require_once '../includes/log_utils.php';
requireLogin();

if (!isClient()) {
    header("Location: ../views/dashboard_admin.php");
    exit;
}

require_once '../includes/db.php';

$idc = $_SESSION['user']['IDC'] ?? $_SESSION['user']['id']; // ID client


// Date din formular
$idv = $_POST['idv'] ?: null;
$ids = $_POST['ids'] ?? null;
$data = $_POST['data'] ?? null;
$ora = $_POST['ora'] ?? null;

// Dacă lipsesc date esențiale, blocăm
if (!$ids || !$data || !$ora) {
    die("Date incomplete pentru programare.");
}

// Dacă vehiculul e nou, îl inserăm
if (!$idv) {
    $marca = $_POST['marca'] ?? '';
    $model = $_POST['model'] ?? '';
    $tip = $_POST['tip'] ?? '';
    $motor = $_POST['motor'] ?? '';
    $serieSasiu = $_POST['serieSasiu'] ?? '';
    $nrInmatriculare = $_POST['nrInmatriculare'] ?? '';

    // Validare minimă
    if (!$marca || !$model || !$serieSasiu || !$nrInmatriculare) {
        die("Completează toate câmpurile necesare pentru vehicul nou.");
    }

    // Verificăm dacă vehiculul există deja după serie/nr
    $stmtCheck = $pdo->prepare("SELECT IDV FROM Vehicul WHERE serieSasiu = ? OR nrInmatriculare = ?");
    $stmtCheck->execute([$serieSasiu, $nrInmatriculare]);
    $idv = $stmtCheck->fetchColumn();

    if (!$idv) {
        // Nu există => îl inserăm
        $stmtIns = $pdo->prepare("INSERT INTO Vehicul (marca, model, tip, motor, serieSasiu, nrInmatriculare)
                                  VALUES (?, ?, ?, ?, ?, ?)");
        $stmtIns->execute([$marca, $model, $tip, $motor, $serieSasiu, $nrInmatriculare]);
        $idv = $pdo->lastInsertId();
    }
}

$dataProg = $data . ' ' . $ora . ':00';

// Verificăm dacă intervalul e ocupat
$verif = $pdo->prepare("
    SELECT COUNT(*) FROM Programare P
    JOIN Prog_Serv PS ON P.IDP = PS.IDP
    WHERE PS.IDS = ? AND P.dataProg = ?
");
$verif->execute([$ids, $dataProg]);
$exista = $verif->fetchColumn();

if ($exista > 0) {
    die("Intervalul selectat este deja ocupat.");
}

// Inserăm programarea
$stmtProg = $pdo->prepare("INSERT INTO Programare (IDC, IDV, dataProg, status) VALUES (?, ?, ?, 'Programat')");
$stmtProg->execute([$idc, $idv, $dataProg]);
$idp = $pdo->lastInsertId();



// Legăm serviciul
$link = $pdo->prepare("INSERT INTO Prog_Serv (IDP, IDS) VALUES (?, ?)");
$link->execute([$idp, $ids]);
$nume = $_SESSION['user']['nume'] . ' ' . $_SESSION['user']['prenume'];
logClientAction($idc, $nume, "Creare programare la $dataProg pentru vehicul IDV $idv și serviciu IDS $ids");

header("Location: ../views/istoric.php?success=1");
exit;
