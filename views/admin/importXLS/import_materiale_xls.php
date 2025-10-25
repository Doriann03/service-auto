<?php
require_once '../../../includes/db.php';
require_once '../../../includes/libraries/SimpleXLSX/src/SimpleXLSX.php';
require_once '../../../includes/auth.php';
require_once '../../../includes/log_utils.php';
requireLogin();
if (!isAdmin()) exit;

use Shuchkin\SimpleXLSX;

if (isset($_FILES['materiale_file'])) {
    $fileTmp = $_FILES['materiale_file']['tmp_name'];

    if ($xlsx = SimpleXLSX::parse($fileTmp)) {
        $rows = $xlsx->rows();
        $count = 0;

        for ($i = 1; $i < count($rows); $i++) {
            $r = $rows[$i];
            $idmat = trim($r[0]);
            $ids = trim($r[1]);
            $denumire = trim($r[2]);
            $pret = trim($r[3]);
            $cantitate = trim($r[4]);

            $check = $pdo->prepare("SELECT * FROM MaterialePiese WHERE IDMat = ?");
            $check->execute([$idmat]);

            if ($check->rowCount()) {
                // UPDATE
                $pdo->prepare("UPDATE MaterialePiese SET IDS=?, denumire=?, pret=?, cantitate=? WHERE IDMat=?")
                    ->execute([$ids, $denumire, $pret, $cantitate, $idmat]);
            } else {
                // INSERT
                $pdo->prepare("INSERT INTO MaterialePiese (IDMat, IDS, denumire, pret, cantitate) 
                               VALUES (?, ?, ?, ?, ?)")
                    ->execute([$idmat, $ids, $denumire, $pret, $cantitate]);
            }

            $count++;
        }

        echo "<p style='color:green;'>✅ Import finalizat: $count materiale/piese procesate.</p>";
    } else {
        echo "<p style='color:red;'>❌ Eroare la citirea fișierului XLSX.</p>";
    }
} else {
    echo "<p style='color:red;'>❌ Niciun fișier încărcat.</p>";
}
if (isAdmin()) {
    $ida = $_SESSION['user']['IDC'] ?? null;
    $nume = $_SESSION['user']['nume'] . ' ' . $_SESSION['user']['prenume'];

    logAdminAction($ida, $nume, "Import materiale XLSX ($count înregistrări)");
}
?>
<p><a href="../materiale.php">⬅ Înapoi la materiale</a></p>
