<?php
require_once '../../../includes/db.php';
require_once '../../../includes/libraries/SimpleXLSX/src/SimpleXLSX.php';
require_once '../../../includes/auth.php';
require_once '../../../includes/log_utils.php';
requireLogin();
if (!isAdmin()) exit;

use Shuchkin\SimpleXLSX;

if (isset($_FILES['angajati_file'])) {
    $fileTmp = $_FILES['angajati_file']['tmp_name'];

    if ($xlsx = SimpleXLSX::parse($fileTmp)) {
        $rows = $xlsx->rows();
        $count = 0;

        for ($i = 1; $i < count($rows); $i++) {
            $r = $rows[$i];
            $idAng = trim($r[0]);
            $nume = trim($r[1]);
            $prenume = trim($r[2]);
            $functie = trim($r[3]);
            $ida = trim($r[4]);

            $check = $pdo->prepare("SELECT * FROM Angajat WHERE IDAngajat = ?");
            $check->execute([$idAng]);

            if ($check->rowCount()) {
                // UPDATE
                $pdo->prepare("UPDATE Angajat SET nume=?, prenume=?, functie=?, IDA=? WHERE IDAngajat=?")
                    ->execute([$nume, $prenume, $functie, $ida, $idAng]);
            } else {
                // INSERT
                $pdo->prepare("INSERT INTO Angajat (IDAngajat, nume, prenume, functie, IDA)
                               VALUES (?, ?, ?, ?, ?)")
                    ->execute([$idAng, $nume, $prenume, $functie, $ida]);
            }

            $count++;
        }

        echo "<p style='color:green;'>✅ Import finalizat: $count angajați procesați.</p>";
    } else {
        echo "<p style='color:red;'>❌ Eroare la citirea fișierului.</p>";
    }
} else {
    echo "<p style='color:red;'>❌ Niciun fișier încărcat.</p>";
}
if (isAdmin()) {
    $ida = $_SESSION['user']['IDC'] ?? null;
    $nume = $_SESSION['user']['nume'] . ' ' . $_SESSION['user']['prenume'];

    logAdminAction($ida, $nume, "Import angajați XLSX ($count înregistrări)");
}
?>
<p><a href="../angajati.php">⬅ Înapoi la angajați</a></p>
