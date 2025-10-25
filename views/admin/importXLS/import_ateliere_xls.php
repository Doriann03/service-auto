<?php
require_once '../../../includes/db.php';
require_once '../../../includes/libraries/SimpleXLSX/src/SimpleXLSX.php';
require_once '../../../includes/auth.php';
require_once '../../../includes/log_utils.php';
requireLogin();
if (!isAdmin()) exit;

use Shuchkin\SimpleXLSX;

if (isset($_FILES['ateliere_file'])) {
    $fileTmp = $_FILES['ateliere_file']['tmp_name'];
    if ($xlsx = SimpleXLSX::parse($fileTmp)) {
        $rows = $xlsx->rows();
        $count = 0;

        for ($i = 1; $i < count($rows); $i++) {
            $r = $rows[$i];
            $ida = trim($r[0]);
            $nume = trim($r[1]);
            $adresa = trim($r[2]);

            $check = $pdo->prepare("SELECT * FROM Atelier WHERE IDA = ?");
            $check->execute([$ida]);

            if ($check->rowCount()) {
                $pdo->prepare("UPDATE Atelier SET nume = ?, adresa = ? WHERE IDA = ?")
                    ->execute([$nume, $adresa, $ida]);
            } else {
                $pdo->prepare("INSERT INTO Atelier (IDA, nume, adresa) VALUES (?, ?, ?)")
                    ->execute([$ida, $nume, $adresa]);
            }
            $count++;
        }

        echo "<p style='color:green;'>✅ Import finalizat: $count ateliere procesate.</p>";
    } else {
        echo "<p style='color:red;'>❌ Eroare la citirea fișierului XLSX.</p>";
    }
} else {
    echo "<p style='color:red;'>❌ Niciun fișier încărcat.</p>";
}
if (isAdmin()) {
    $ida = $_SESSION['user']['IDC'] ?? null;
    $nume = $_SESSION['user']['nume'] . ' ' . $_SESSION['user']['prenume'];
    logAdminAction($ida, $nume, "Import ateliere XLSX ($count înregistrări)");
}
?>
<p><a href="../ateliere.php">⬅ Înapoi la ateliere</a></p>
