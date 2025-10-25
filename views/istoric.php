<?php
require_once '../includes/auth.php';
requireLogin();
if (!isClient()) {
    header("Location: dashboard_admin.php");
    exit;
}
require_once '../includes/db.php';

$idc = $_SESSION['user']['IDC'] ?? $_SESSION['user']['id'];

// Obținem toate programările + lucrări
$stmt = $pdo->prepare("
    SELECT P.IDP, P.dataProg, P.status,
           V.marca, V.model, V.nrInmatriculare,
           S.nume AS serviciu,
           L.pret, L.descriere, L.dataInitiala, L.dataFinala
    FROM Programare P
    JOIN Vehicul V ON P.IDV = V.IDV
    JOIN Prog_Serv PS ON P.IDP = PS.IDP
    JOIN Serviciu S ON PS.IDS = S.IDS
    LEFT JOIN Lucrare L ON P.IDP = L.IDP
    WHERE P.IDC = ?
    ORDER BY P.dataProg DESC
");
$stmt->execute([$idc]);
$programari = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>📄 Istoric programări și lucrări</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .status-Programat { color: #0066cc; font-weight: bold; }
        .status-In { color: #e67e22; font-weight: bold; }
        .status-Finalizat { color: #27ae60; font-weight: bold; }
        .status-Anulat { color: #c0392b; font-weight: bold; }
        .lucrare { margin-top: 5px; font-size: 0.9em; color: #444; }
        .btn-export {
            background-color: #28a745;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin-bottom: 20px;
            display: inline-block;
        }
        .btn-export:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<h2>📄 Istoric programări și lucrări</h2>

<!-- Buton de export -->
<a href="../includes/export_istoric_pdf.php" target="_blank" class="btn-export">📄 Exportă PDF</a>

<?php if (isset($_GET['success'])): ?>
    <p style="color: green;">✅ Programarea a fost înregistrată cu succes.</p>
<?php endif; ?>

<input type="text" id="searchInput" placeholder="Caută în tabel..." style="margin-bottom: 15px;">

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>Dată</th>
            <th>Vehicul</th>
            <th>Serviciu</th>
            <th>Status</th>
            <th>Lucrare</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($programari as $p): ?>
            <tr>
                <td><?= date('d.m.Y H:i', strtotime($p['dataProg'])) ?></td>
                <td><?= htmlspecialchars("{$p['marca']} {$p['model']} ({$p['nrInmatriculare']})") ?></td>
                <td><?= htmlspecialchars($p['serviciu']) ?></td>
                <td class="status-<?= str_replace(' ', '', $p['status']) ?>"><?= $p['status'] ?></td>
                <td>
                    <?php if ($p['pret'] !== null): ?>
                        <div class="lucrare">
                            <strong>Preț:</strong> <?= number_format($p['pret'], 2) ?> RON<br>
                            <strong>Descriere:</strong> <?= htmlspecialchars($p['descriere']) ?><br>
                            <strong>Perioadă:</strong>
                            <?= date('d.m.Y H:i', strtotime($p['dataInitiala'])) ?> - 
                            <?= date('d.m.Y H:i', strtotime($p['dataFinala'])) ?>
                        </div>
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
document.getElementById("searchInput").addEventListener("input", function () {
    const val = this.value.toLowerCase();
    document.querySelectorAll("table tbody tr").forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(val) ? "" : "none";
    });
});
</script>

<p><a href="dashboard_client.php">⬅ Înapoi</a></p>
</body>
</html>
