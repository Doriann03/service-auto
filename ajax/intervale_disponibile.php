<?php
require_once '../includes/db.php';

// Validare parametri
if (!isset($_GET['ids'], $_GET['data'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Lipsesc parametri necesari.']);
    exit;
}

$ids = (int) $_GET['ids'];
$data = $_GET['data']; // format: YYYY-MM-DD

// Verificăm durata serviciului
$stmt = $pdo->prepare("SELECT durata_estimata FROM Serviciu WHERE IDS = ?");
$stmt->execute([$ids]);
$durata = $stmt->fetchColumn();

if (!$durata) {
    http_response_code(404);
    echo json_encode(['error' => 'Serviciu inexistent.']);
    exit;
}

// Construim intervalele orare 08:00 - 17:30
$intervale = [];
$start = new DateTime("$data 08:00");
$end = new DateTime("$data 17:30");

while ($start <= $end) {
    $intervale[] = $start->format('H:i');
    $start->modify('+30 minutes');
}

// Verificăm programările existente în acea zi
$stmt = $pdo->prepare("
    SELECT dataProg FROM Programare P
    JOIN Prog_Serv PS ON P.IDP = PS.IDP
    WHERE PS.IDS = ? AND DATE(P.dataProg) = ?
");
$stmt->execute([$ids, $data]);
$programari = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Transformăm programările în listă de ore ocupate
$oreOcupate = array_map(function ($dt) {
    return (new DateTime($dt))->format('H:i');
}, $programari);

// Pregătim lista finală
$rezultat = [];
foreach ($intervale as $ora) {
    $rezultat[] = [
        'ora' => $ora,
        'status' => in_array($ora, $oreOcupate) ? 'Ocupat' : 'Liber'
    ];
}

header('Content-Type: application/json');
echo json_encode($rezultat);
