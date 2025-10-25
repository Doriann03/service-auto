<?php
require_once '../../includes/auth.php';
requireLogin();
if (!isAdmin()) {
    header("Location: ../dashboard_client.php");
    exit;
}
require_once '../../includes/db.php';

$startDate = $_GET['start'] ?? date('Y-m-01');
$endDate = $_GET['end'] ?? date('Y-m-d');

$startSQL = $startDate . ' 00:00:00';
$endSQL = $endDate . ' 23:59:59';

// Programări și lucrări
$totalProgramari = $pdo->query("SELECT COUNT(*) FROM Programare WHERE dataProg BETWEEN '$startSQL' AND '$endSQL'")->fetchColumn();
$totalLucrari = $pdo->query("SELECT COUNT(*) FROM Lucrare WHERE dataInitiala BETWEEN '$startSQL' AND '$endSQL'")->fetchColumn();
$totalIncasari = $pdo->query("SELECT SUM(pret) FROM Lucrare WHERE dataInitiala BETWEEN '$startSQL' AND '$endSQL'")->fetchColumn() ?: 0;

// Clienți activi (cu programări)
$clientiActivi = $pdo->query("SELECT COUNT(DISTINCT IDC) FROM Programare WHERE dataProg BETWEEN '$startSQL' AND '$endSQL'")->fetchColumn();

// Clienți total
$totalClienti = $pdo->query("SELECT COUNT(*) FROM Client")->fetchColumn();

// Vehicule unice în perioada
$vehiculeUnice = $pdo->query("SELECT COUNT(DISTINCT IDV) FROM Programare WHERE dataProg BETWEEN '$startSQL' AND '$endSQL'")->fetchColumn();

// Servicii cele mai frecvente
$topServicii = $pdo->query("
    SELECT S.nume, COUNT(*) AS numar
    FROM Prog_Serv PS
    JOIN Serviciu S ON PS.IDS = S.IDS
    JOIN Programare P ON PS.IDP = P.IDP
    WHERE P.dataProg BETWEEN '$startSQL' AND '$endSQL'
    GROUP BY S.nume
    ORDER BY numar DESC
    LIMIT 5
")->fetchAll();

// Încasări zilnice
$incasariZilnice = $pdo->query("
    SELECT DATE(dataInitiala) AS ziua, SUM(pret) AS total
    FROM Lucrare
    WHERE dataInitiala BETWEEN '$startSQL' AND '$endSQL'
    GROUP BY ziua
    ORDER BY ziua
")->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>📊 Rapoarte</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<p><a href="../dashboard_admin.php">⬅ Înapoi</a></p>
<h2>📊 Rapoarte detaliate Service Auto</h2>

<form method="GET" style="margin-bottom: 20px;">
    <label>De la: <input type="date" name="start" value="<?= $startDate ?>"></label>
    <label>Până la: <input type="date" name="end" value="<?= $endDate ?>"></label>
    <button type="submit">Generează</button>
</form>

<h3>📌 Rezumat perioadă <?= htmlspecialchars($startDate) ?> → <?= htmlspecialchars($endDate) ?></h3>
<ul>
    <li>🗓 Programări: <strong><?= $totalProgramari ?></strong></li>
    <li>🛠 Lucrări efectuate: <strong><?= $totalLucrari ?></strong></li>
    <li>🚗 Vehicule programate: <strong><?= $vehiculeUnice ?></strong></li>
    <li>👥 Clienți activi: <strong><?= $clientiActivi ?></strong></li>
    <li>👥 Total clienți în sistem: <strong><?= $totalClienti ?></strong></li>
    <li>💸 Încasări totale: <strong><?= number_format($totalIncasari, 2) ?> lei</strong></li>
</ul>

<h3>🔥 Top 5 servicii solicitate</h3>
<table border="1" cellpadding="6">
    <tr><th>Serviciu</th><th>Număr programări</th></tr>
    <?php foreach ($topServicii as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s['nume']) ?></td>
            <td><?= $s['numar'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>📅 Încasări zilnice</h3>
<table border="1" cellpadding="6">
    <tr><th>Dată</th><th>Total încasat</th></tr>
    <?php foreach ($incasariZilnice as $zi => $total): ?>
        <tr>
            <td><?= $zi ?></td>
            <td><?= number_format($total, 2) ?> lei</td>
        </tr>
    <?php endforeach; ?>
</table>

<canvas id="barChart" height="100" style="margin-top: 30px;"></canvas>

<script>
    const ctx = document.getElementById('barChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($topServicii, 'nume')) ?>,
            datasets: [{
                label: 'Nr. programări',
                data: <?= json_encode(array_column($topServicii, 'numar')) ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>

</body>
</html>
