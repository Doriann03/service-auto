<?php
require_once 'db.php';

function logClientAction($idc, $nume, $actiune) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO IstoricClient (IDC, numeClient, actiune, dataOra) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$idc, $nume, $actiune]);
}

function logAdminAction($IDAdmin, $numeAdmin, $actiune) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO IstoricAdmin (IDAdmin, numeAdmin, actiune, dataOra) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$IDAdmin, $numeAdmin, $actiune]);
}
