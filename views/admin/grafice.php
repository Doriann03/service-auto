<?php
require_once '../../includes/auth.php';
requireLogin();
if (!isAdmin()) {
    header("Location: ../dashboard_client.php");
    exit;
}
require_once '../../includes/db.php';

// Date existente
$progData = $pdo->query("
    SELECT DATE_FORMAT(dataProg, '%Y-%m') AS luna, COUNT(*) AS total
    FROM Programare
    WHERE dataProg >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY luna
    ORDER BY luna ASC
")->fetchAll(PDO::FETCH_KEY_PAIR);

$incasariData = $pdo->query("
    SELECT DATE_FORMAT(dataInitiala, '%Y-%m') AS luna, SUM(pret) AS total
    FROM Lucrare
    WHERE dataInitiala >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY luna
    ORDER BY luna ASC
")->fetchAll(PDO::FETCH_KEY_PAIR);

$topServicii = $pdo->query("
    SELECT S.nume, COUNT(*) AS total
    FROM Prog_Serv PS
    JOIN Serviciu S ON PS.IDS = S.IDS
    JOIN Programare P ON PS.IDP = P.IDP
    GROUP BY S.nume
    ORDER BY total DESC
    LIMIT 5
")->fetchAll();

// 📊 Programări per atelier
$progPerAtelier = $pdo->query("
    SELECT A.nume, COUNT(*) AS total
    FROM Programare P
    JOIN Prog_Serv PS ON P.IDP = PS.IDP
    JOIN Serviciu S ON PS.IDS = S.IDS
    JOIN Atelier A ON S.IDA = A.IDA
    GROUP BY A.nume
    ORDER BY total DESC
")->fetchAll(PDO::FETCH_KEY_PAIR);

// 👥 Angajați per atelier
$angajatiPerAtelier = $pdo->query("
    SELECT A.nume, COUNT(*) AS total
    FROM Angajat AG
    JOIN Atelier A ON AG.IDA = A.IDA
    GROUP BY A.nume
    ORDER BY total DESC
")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>📈 Grafice Activitate</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        canvas {
            max-width: 1200px;
            margin: 40px auto;
            display: block;
        }
    </style>
</head>
<body>
<p><a href="../dashboard_admin.php">⬅ Înapoi</a></p>
<h2>📈 Grafice activitate Service Auto</h2>

<!-- Export PDF -->
<form action="export_grafice_pdf.php" method="post" id="exportForm">
    <input type="hidden" name="charts" id="chartsData">
    <button type="submit" onclick="prepareExport()">📄 Descarcă grafice în PDF</button>
</form>

<canvas id="programariChart" width="800" height="300"></canvas>

<canvas id="incasariChart" width="800" height="300"></canvas>
<canvas id="serviciiChart" width="800" height="300"></canvas>
<canvas id="atelierChart" width="800" height="300"></canvas>
<canvas id="angajatiChart" width="800" height="300"></canvas>

<script>
const programariCtx = document.getElementById('programariChart');
const incasariCtx = document.getElementById('incasariChart');
const serviciiCtx = document.getElementById('serviciiChart');
const atelierCtx = document.getElementById('atelierChart');
const angajatiCtx = document.getElementById('angajatiChart');

// Programări pe lună
new Chart(programariCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_keys($progData)) ?>,
        datasets: [{
            label: 'Programări / lună',
            data: <?= json_encode(array_values($progData)) ?>,
            borderColor: 'rgba(75,192,192,1)',
            backgroundColor: 'rgba(75,192,192,0.2)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        plugins: { title: { display: true, text: '📅 Programări lunare (12 luni)' } },
        responsive: true
    }
});

// Încasări pe lună
new Chart(incasariCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_keys($incasariData)) ?>,
        datasets: [{
            label: 'Încasări (lei)',
            data: <?= json_encode(array_map('floatval', array_values($incasariData))) ?>,
            backgroundColor: 'rgba(255,159,64,0.6)',
            borderColor: 'rgba(255,159,64,1)',
            borderWidth: 1
        }]
    },
    options: {
        plugins: { title: { display: true, text: '💰 Încasări lunare' } },
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});

// Servicii populare
new Chart(serviciiCtx, {
    type: 'pie',
    data: {
        labels: <?= json_encode(array_column($topServicii, 'nume')) ?>,
        datasets: [{
            data: <?= json_encode(array_column($topServicii, 'total')) ?>,
            backgroundColor: ['#36A2EB', '#FF6384', '#FFCE56', '#4BC0C0', '#9966FF']
        }]
    },
    options: {
        plugins: { title: { display: true, text: '🔧 Top 5 servicii populare' } },
        responsive: true
    }
});

// Programări per atelier
new Chart(atelierCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_keys($progPerAtelier)) ?>,
        datasets: [{
            label: 'Programări',
            data: <?= json_encode(array_values($progPerAtelier)) ?>,
            backgroundColor: 'rgba(153,102,255,0.6)'
        }]
    },
    options: {
        plugins: { title: { display: true, text: '🏢 Programări per atelier' } },
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});

// Angajați per atelier
new Chart(angajatiCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_keys($angajatiPerAtelier)) ?>,
        datasets: [{
            label: 'Angajați',
            data: <?= json_encode(array_values($angajatiPerAtelier)) ?>,
            backgroundColor: 'rgba(54,162,235,0.6)'
        }]
    },
    options: {
        plugins: { title: { display: true, text: '👥 Număr angajați per atelier' } },
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});

// Export PDF
function prepareExport() {
    const data = {
        chart1: programariCtx.toDataURL('image/png'),
        chart2: incasariCtx.toDataURL('image/png'),
        chart3: serviciiCtx.toDataURL('image/png'),
        chart4: atelierCtx.toDataURL('image/png'),
        chart5: angajatiCtx.toDataURL('image/png')
    };
    document.getElementById('chartsData').value = JSON.stringify(data);
}
</script>
</body>
</html>
