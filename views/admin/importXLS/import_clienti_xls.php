<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../../includes/db.php';
require_once '../../../includes/libraries/SimpleXLSX/src/SimpleXLSX.php';
require_once '../../../includes/auth.php';
require_once '../../../includes/log_utils.php';
requireLogin();
if (!isAdmin()) exit;

use Shuchkin\SimpleXLSX;

if (isset($_FILES['clienti_file'])) {
    $fileTmp = $_FILES['clienti_file']['tmp_name'];
    if ($xlsx = SimpleXLSX::parse($fileTmp)) {
        $rows = $xlsx->rows();
        $count = 0;

        // Sar prima linie (header)
        for ($i = 1; $i < count($rows); $i++) {
            $r = $rows[$i];
            $idc = trim($r[0]);
            $nume = trim($r[1]);
            $prenume = trim($r[2]);
            $telefon = trim($r[3]);
            $email = trim($r[4]);
            $username = trim($r[5]);
            $parola = trim($r[6]);
            $tip = trim($r[7]);

            $hash = sha1($parola);

            // Verificăm dacă clientul există (după ID)
            $check = $pdo->prepare("SELECT * FROM Client WHERE IDC = ?");
            $check->execute([$idc]);

            if ($check->rowCount()) {
                // UPDATE
                $pdo->prepare("UPDATE Client SET nume=?, prenume=?, telefon=?, email=?, username=?, password=?, tipUtilizator=? WHERE IDC=?")
                    ->execute([$nume, $prenume, $telefon, $email, $username, $hash, $tip, $idc]);
            } else {
                // INSERT
                $pdo->prepare("INSERT INTO Client (IDC, nume, prenume, telefon, email, username, password, tipUtilizator) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
                    ->execute([$idc, $nume, $prenume, $telefon, $email, $username, $hash, $tip]);
            }
            $count++;
        }
        echo "<p style='color:green;'>✅ Import finalizat: $count clienți procesați.</p>";
    } else {
        echo "<p style='color:red;'>❌ Eroare la citirea fișierului.</p>";
    }
} else {
    echo "<p style='color:red;'>❌ Niciun fișier încărcat.</p>";
}
if (isAdmin()) {
    $ida = $_SESSION['user']['IDC'] ?? null;
    $nume = $_SESSION['user']['nume'] . ' ' . $_SESSION['user']['prenume'];

    logAdminAction($ida, $nume, "Import clienți XLSX ($count înregistrări)");
}

?>
<p><a href="../clienti.php">⬅ Înapoi la clienți</a></p>
