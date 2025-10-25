<?php
require_once '../../../includes/db.php';
require_once '../../../includes/libraries/SimpleXLSX/src/SimpleXLSX.php';
require_once '../../../includes/auth.php';
require_once '../../../includes/log_utils.php';
requireLogin();
if (!isAdmin()) exit;

use Shuchkin\SimpleXLSX;

if (isset($_FILES['servicii_file'])) {
    $fileTmp = $_FILES['servicii_file']['tmp_name'];

    if ($xlsx = SimpleXLSX::parse($fileTmp)) {
        $rows = $xlsx->rows();
        $count = 0;

        for ($i = 1; $i < count($rows); $i++) {
            $r = $rows[$i];
            $ids = trim($r[0]);
            $nume = trim($r[1]);
            $descriere = trim($r[2]);
            $durata = trim($r[3]);
            $ida = trim($r[4]);

            $check = $pdo->prepare("SELECT * FROM Serviciu WHERE IDS = ?");
            $check->execute([$ids]);

            if ($check->rowCount()) {
                // UPDATE
                $pdo->prepare("UPDATE Serviciu SET nume=?, descriere=?, durata_estimata=?, IDA=? WHERE IDS=?")
                    ->execute([$nume, $descriere, $durata, $ida, $ids]);
            } else {
                // INSERT
                $pdo->prepare("INSERT INTO Serviciu (IDS, nume, descriere, durata_estimata, IDA)
                               VALUES (?, ?, ?, ?, ?)")
                    ->execute([$ids, $nume, $descriere, $durata, $ida]);
            }

            $count++;
        }

        echo "<p style='color:green;'>✅ Import finalizat: $count servicii procesate.</p>";
    } else {
        echo "<p style='color:red;'>❌ Eroare la citirea fișierului XLSX.</p>";
    }
} else {
    echo "<p style='color:red;'>❌ Niciun fișier încărcat.</p>";
}
if (isAdmin()) {
    $ida = $_SESSION['user']['IDC'] ?? null;
    $nume = $_SESSION['user']['nume'] . ' ' . $_SESSION['user']['prenume'];

    logAdminAction($ida, $nume, "Import servicii XLSX ($count înregistrări)");
}

?>
<p><a href="../servicii.php">⬅ Înapoi la servicii</a></p>
