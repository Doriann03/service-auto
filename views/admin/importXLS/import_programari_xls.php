<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../../includes/db.php';
require_once '../../../includes/libraries/SimpleXLSX/src/SimpleXLSX.php';
require_once '../../../includes/auth.php';
require_once '../../../includes/log_utils.php';

use Shuchkin\SimpleXLSX;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['programari_file'])) {
    $file = $_FILES['programari_file']['tmp_name'];

    if ($xlsx = SimpleXLSX::parse($file)) {
        $rows = $xlsx->rows();
        $rowCount = 0;

        // Presupunem structura: IDC, IDV, IDS, DataProgramare, Status
        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            if (count($row) < 5) continue;

            [$idc, $idv, $ids, $dataProg, $status] = $row;

            if (!$idc || !$idv || !$ids || !$dataProg || !$status) continue;

            // Căutăm dacă există deja programarea
            $stmt = $pdo->prepare("SELECT IDP FROM Programare WHERE IDC = ? AND IDV = ? AND dataProg = ?");
            $stmt->execute([$idc, $idv, $dataProg]);
            $existing = $stmt->fetch();

            if ($existing) {
                // UPDATE Programare
                $pdo->prepare("UPDATE Programare SET status = ? WHERE IDP = ?")
                    ->execute([$status, $existing['IDP']]);

                // UPDATE serviciu în Prog_Serv
                $pdo->prepare("UPDATE Prog_Serv SET IDS = ? WHERE IDP = ?")
                    ->execute([$ids, $existing['IDP']]);
            } else {
                // INSERT Programare
                $stmt = $pdo->prepare("INSERT INTO Programare (IDC, IDV, dataProg, status) VALUES (?, ?, ?, ?)");
                $stmt->execute([$idc, $idv, $dataProg, $status]);

                $idp = $pdo->lastInsertId();

                // INSERT în Prog_Serv
                $stmt = $pdo->prepare("INSERT INTO Prog_Serv (IDP, IDS) VALUES (?, ?)");
                $stmt->execute([$idp, $ids]);
            }

            $rowCount++;
        }

        echo "<p style='color: green;'>✅ Import realizat cu succes: $rowCount programări procesate.</p>";
        //echo "<p><a href='../programari.php'>⬅ Înapoi la programări</a></p>";
    } else {
        echo "<p style='color: red;'>❌ Eroare la citirea fișierului XLSX.</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Niciun fișier încărcat.</p>";
}
if (isAdmin()) {
    $ida = $_SESSION['user']['IDC'] ?? null;
    $nume = $_SESSION['user']['nume'] . ' ' . $_SESSION['user']['prenume'];
    logAdminAction($ida, $nume, "Import programari XLSX ($rowCount înregistrări)");
}
?>
<p><a href='../programari.php'>⬅ Înapoi la programări</a></p>