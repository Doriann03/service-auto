<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

requireLogin();
if (!isClient()) {
    header("Location: ../views/dashboard_admin.php");
    exit;
}

// Obținem serviciile și datele atelierelor
$sql = "
    SELECT S.nume AS nume_serviciu, S.descriere, S.durata_estimata, 
           A.nume AS atelier, A.adresa
    FROM Serviciu S
    JOIN Atelier A ON S.IDA = A.IDA
    ORDER BY S.nume ASC
";

$stmt = $pdo->query($sql);
$servicii = $stmt->fetchAll();
