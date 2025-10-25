<?php
require_once '../includes/db.php';

$data = $_POST['data'];
$ids = $_POST['ids'];

$ore = [
    "08:00", "09:00", "10:00", "11:00",
    "12:00", "13:00", "14:00", "15:00",
    "16:00", "17:00"
];

echo "<table border='1' cellpadding='8'><tr><th>Ora</th><th>Status</th><th>Selectează</th></tr>";

foreach ($ore as $ora) {
    $datetime = "$data $ora:00";

    // Verificare dacă ora este ocupată complet (programare pentru acel serviciu deja salvată)
    $stmt1 = $pdo->prepare("
        SELECT status FROM Programare P
        JOIN Prog_Serv PS ON P.IDP = PS.IDP
        WHERE PS.IDS = ? AND P.dataProg = ?
    ");
    $stmt1->execute([$ids, $datetime]);
    $rezultat = $stmt1->fetch();

    // Setare status
    $status = "Disponibil";
    $culoare = "green";
    $disabled = "";

    if ($rezultat) {
        if ($rezultat['status'] === 'In lucru') {
            $status = "În lucru";
            $culoare = "orange";
            $disabled = "disabled";
        } elseif ($rezultat['status'] === 'Programat' || $rezultat['status'] === 'Finalizat') {
            $status = "Ocupat";
            $culoare = "red";
            $disabled = "disabled";
        }
    }

    echo "<tr style='background-color:$culoare'>
        <td>$ora</td>
        <td>$status</td>
        <td>";
    if ($disabled) {
        echo "<input type='radio' disabled>";
    } else {
        echo "<input type='radio' name='dataProg' value='$datetime' required>";
    }
    echo "</td></tr>";
}

echo "</table>";
