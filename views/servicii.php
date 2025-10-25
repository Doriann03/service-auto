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

require_once '../controllers/serviciiController.php';
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Servicii disponibile</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
    <h2>📋 Servicii disponibile</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Denumire</th>
            <th>Descriere</th>
            <th>Durată estimată</th>
            <th>Atelier</th>
            <th>Adresă atelier</th>
        </tr>
        <?php foreach ($servicii as $serviciu): ?>
            <tr>
                <td><?= htmlspecialchars($serviciu['nume_serviciu']) ?></td>
                <td><?= nl2br(htmlspecialchars($serviciu['descriere'])) ?></td>
                <td><?= $serviciu['durata_estimata'] ?> min</td>
                <td><?= htmlspecialchars($serviciu['atelier']) ?></td>
                <td><?= htmlspecialchars($serviciu['adresa']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="dashboard_client.php">⬅ Înapoi la dashboard</a></p>
</body>
</html>
