<?php
require_once '../../includes/auth.php';
requireLogin();
if (!isAdmin()) {
    header("Location: ../dashboard_client.php");
    exit;
}
require_once '../../includes/db.php';

$coloanePermise = ['serviciu', 'denumire', 'pret', 'cantitate'];
$sort = in_array($_GET['sort'] ?? '', $coloanePermise) ? $_GET['sort'] : 'denumire';
$dir = ($_GET['dir'] ?? '') === 'desc' ? 'desc' : 'asc';

// Dropdown servicii
$servicii = $pdo->query("SELECT IDS, nume FROM Serviciu ORDER BY nume")->fetchAll();

// Filtrare
$where = [];
$params = [];

if (!empty($_GET['denumire'])) {
    $where[] = "M.denumire LIKE ?";
    $params[] = '%' . $_GET['denumire'] . '%';
}
if (!empty($_GET['ids'])) {
    $where[] = "M.IDS = ?";
    $params[] = $_GET['ids'];
}

$whereSQL = $where ? "WHERE " . implode(" AND ", $where) : "";

// Sortare pe coloane + interogare
$sql = "SELECT M.*, S.nume AS serviciu FROM MaterialePiese M
        JOIN Serviciu S ON M.IDS = S.IDS
        $whereSQL
        ORDER BY $sort $dir";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$materiale = $stmt->fetchAll();

function sortLink($coloana, $eticheta, $sort, $dir) {
    $nouDir = ($sort === $coloana && $dir === 'asc') ? 'desc' : 'asc';
    $icon = ($sort === $coloana) ? ($dir === 'asc' ? ' 🔼' : ' 🔽') : '';
    $query = $_GET;
    $query['sort'] = $coloana;
    $query['dir'] = $nouDir;
    return '<a href="?' . http_build_query($query) . '">' . $eticheta . $icon . '</a>';
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>🧩 Materiale și Piese</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        table input, select, textarea {
            width: 100%;
            box-sizing: border-box;
        }
    </style>
</head>
<body>

<p><a href="../dashboard_admin.php">⬅ Înapoi</a></p>
<h2>🧩 Gestionare Materiale/Piese</h2>

<!-- Formulare -->
<div style="display: flex; gap: 40px; align-items: flex-start;">
    <div style="flex: 1;">
        <h3>➕ Adaugă material/piesă</h3>
        <form action="../../controllers/materialeController.php" method="POST">
            <label>Denumire:</label><br>
            <input type="text" name="denumire" required><br>

            <label>Preț (lei):</label><br>
            <input type="number" name="pret" step="0.01" required><br>

            <label>Cantitate:</label><br>
            <input type="number" name="cantitate" step="0.01" value="1"><br>

            <label>Serviciu:</label><br>
            <select name="ids" required>
                <?php foreach ($servicii as $s): ?>
                    <option value="<?= $s['IDS'] ?>"><?= htmlspecialchars($s['nume']) ?></option>
                <?php endforeach; ?>
            </select><br><br>

            <button type="submit" name="action" value="add">Adaugă</button>
        </form>
    </div>

    <div style="flex: 1;">
        <h3>🔎 Filtrare materiale</h3>
        <form method="GET">
            <label>Denumire:</label><br>
            <input type="text" name="denumire" value="<?= $_GET['denumire'] ?? '' ?>"><br>

            <label>Serviciu:</label><br>
            <select name="ids">
                <option value="">-- Oricare --</option>
                <?php foreach ($servicii as $s): ?>
                    <option value="<?= $s['IDS'] ?>" <?= ($_GET['ids'] ?? '') == $s['IDS'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['nume']) ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <button type="submit">Filtrează</button>
            <a href="materiale.php"><button type="button">Resetează</button></a>
        </form>
    </div>
</div>

<hr>

<!-- Căutare + Import/Export -->
<div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px; flex-wrap: wrap;">
    <div>
        <label for="searchInput">🔎 Căutare rapidă</label><br>
        <input type="text" id="searchInput" placeholder="Caută după orice câmp...">
    </div>

    <form action="exportXLS/export_materiale_xls.php" method="post">
        <label>📤 Export XLSX</label><br>
        <button type="submit">⬇ Exportă</button>
    </form>

    <form action="importXLS/import_materiale_xls.php" method="POST" enctype="multipart/form-data">
        <label>📥 Import XLSX</label><br>
        <input type="file" name="materiale_file" accept=".xlsx" required>
        <button type="submit">Import</button>
    </form>
</div>

<h3>📋 Listă materiale/piese</h3>
<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th><?= sortLink('serviciu', 'Serviciu', $sort, $dir) ?></th>
            <th><?= sortLink('denumire', 'Denumire', $sort, $dir) ?></th>
            <th><?= sortLink('pret', 'Preț', $sort, $dir) ?></th>
            <th><?= sortLink('cantitate', 'Cantitate', $sort, $dir) ?></th>
            <th>Acțiuni</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($materiale as $m): ?>
            <tr>
                <form action="../../controllers/materialeController.php" method="POST">
                    <td><?= htmlspecialchars($m['serviciu']) ?></td>
                    <td><input type="text" name="denumire" value="<?= htmlspecialchars($m['denumire']) ?>"></td>
                    <td><input type="number" name="pret" step="0.01" value="<?= $m['pret'] ?>"></td>
                    <td><input type="number" name="cantitate" step="0.01" value="<?= $m['cantitate'] ?>"></td>
                    <td>
                        <input type="hidden" name="idmat" value="<?= $m['IDMat'] ?>">
                        <button type="submit" name="action" value="update">Salvează</button>
                        <button type="submit" name="action" value="delete" onclick="return confirm('Ștergi acest material?')">Șterge</button>
                    </td>
                </form>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
document.getElementById("searchInput").addEventListener("input", function () {
    const term = this.value.toLowerCase();
    document.querySelectorAll("table tbody tr").forEach(row => {
        let match = false;
        row.querySelectorAll("td").forEach(cell => {
            const input = cell.querySelector("input");
            const select = cell.querySelector("select");
            if (input && input.value.toLowerCase().includes(term)) match = true;
            if (select && select.options[select.selectedIndex].text.toLowerCase().includes(term)) match = true;
            if (cell.textContent.toLowerCase().includes(term)) match = true;
        });
        row.style.display = match ? "" : "none";
    });
});
</script>

</body>
</html>
