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

$count = 0;
if (isset($_FILES['vehicule_file'])) {
    $fileTmp = $_FILES['vehicule_file']['tmp_name'];
    if ($xlsx = SimpleXLSX::parse($fileTmp)) {
        $rows = $xlsx->rows();
        for ($i = 1; $i < count($rows); $i++) {
            $r = $rows[$i];
            [$idv, $marca, $model, $tip, $motor, $nrInmatriculare, $serieSasiu] = array_map('trim', $r);

            if (!$marca || !$model || !$nrInmatriculare || !$serieSasiu) continue;

            $stmt = $pdo->prepare("SELECT IDV FROM Vehicul WHERE IDV = ?");
            $stmt->execute([$idv]);
            if ($stmt->fetch()) {
                $pdo->prepare("UPDATE Vehicul SET marca=?, model=?, tip=?, motor=?, nrInmatriculare=?, serieSasiu=? WHERE IDV=?")
                    ->execute([$marca, $model, $tip, $motor, $nrInmatriculare, $serieSasiu, $idv]);
            } else {
                $pdo->prepare("INSERT INTO Vehicul (IDV, marca, model, tip, motor, nrInmatriculare, serieSasiu)
                               VALUES (?, ?, ?, ?, ?, ?, ?)")
                    ->execute([$idv, $marca, $model, $tip, $motor, $nrInmatriculare, $serieSasiu]);
            }

            $count++;
        }
        echo "<p style='color:green;'>✅ Import finalizat: $count vehicule procesate.</p>";
    } else {
        echo "<p style='color:red;'>❌ Eroare la citirea fișierului XLSX.</p>";
    }
} else {
    echo "<p style='color:red;'>❌ Niciun fișier încărcat.</p>";
}if (isAdmin()) {
    $ida = $_SESSION['user']['IDC'] ?? null;
    $nume = $_SESSION['user']['nume'] . ' ' . $_SESSION['user']['prenume'];
    logAdminAction($ida, $nume, "Import vehicule XLSX ($count înregistrări)");
}
?>
<p><a href="../vehicule.php">⬅ Înapoi</a></p>
