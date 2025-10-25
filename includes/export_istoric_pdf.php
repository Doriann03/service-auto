<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../includes/auth.php';
requireLogin();

if (!isClient()) {
    header("Location: dashboard_admin.php");
    exit;
}

require_once '../includes/db.php';
require_once '../includes/libraries/dompdf/autoload.php';

use Dompdf\Dompdf;

$idc = $_SESSION['user']['IDC'] ?? $_SESSION['user']['id'];

$stmt = $pdo->prepare("
    SELECT P.dataProg, P.status,
           V.marca, V.model, V.nrInmatriculare,
           S.nume AS serviciu,
           L.pret, L.descriere, L.dataInitiala, L.dataFinala
    FROM Programare P
    JOIN Vehicul V ON P.IDV = V.IDV
    JOIN Prog_Serv PS ON P.IDP = PS.IDP
    JOIN Serviciu S ON PS.IDS = S.IDS
    LEFT JOIN Lucrare L ON P.IDP = L.IDP
    WHERE P.IDC = ?
    ORDER BY P.dataProg DESC
");
$stmt->execute([$idc]);
$programari = $stmt->fetchAll();

$html = '<h2 align="center">Istoric programari si lucrari</h2>';
$html .= '<table border="1" cellpadding="5" cellspacing="0" width="100%">';
$html .= '<thead>
            <tr>
                <th>Dată</th>
                <th>Vehicul</th>
                <th>Serviciu</th>
                <th>Status</th>
                <th>Lucrare</th>
            </tr>
          </thead><tbody>';

foreach ($programari as $p) {
    $html .= '<tr>';
    $html .= '<td>' . date('d.m.Y H:i', strtotime($p['dataProg'])) . '</td>';
    $html .= '<td>' . $p['marca'] . ' ' . $p['model'] . ' (' . $p['nrInmatriculare'] . ')</td>';
    $html .= '<td>' . $p['serviciu'] . '</td>';
    $html .= '<td>' . $p['status'] . '</td>';

    $lucrare = '—';
    if ($p['pret'] !== null) {
        $lucrare = 'Pret: ' . number_format($p['pret'], 2) . ' RON | ';
        $lucrare .= 'Descriere: ' . $p['descriere'] . ' | ';
        $lucrare .= 'Perioada: ' . date('d.m.Y H:i', strtotime($p['dataInitiala'])) .
                    ' - ' . date('d.m.Y H:i', strtotime($p['dataFinala']));
    }
    $html .= '<td>' . $lucrare . '</td>';
    $html .= '</tr>';
}

$html .= '</tbody></table>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("istoric_programari_client.pdf", ["Attachment" => false]);
exit;