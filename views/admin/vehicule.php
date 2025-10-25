<?php
require_once '../../includes/auth.php';
requireLogin();
if (!isAdmin()) {
    header("Location: ../dashboard_client.php");
    exit;
}

require_once '../../includes/db.php';

// Clienți pentru dropdown
$clienti = $pdo->query("SELECT IDC, nume, prenume FROM Client ORDER BY nume")->fetchAll();

// Coloane permise pentru sortare
$sortColoanePermise = ['marca', 'model', 'tip', 'motor', 'nrInmatriculare', 'serieSasiu', 'nume_client'];
$sort = in_array($_GET['sort'] ?? '', $sortColoanePermise) ? $_GET['sort'] : 'marca';
$dir = ($_GET['dir'] ?? '') === 'desc' ? 'desc' : 'asc';

// Filtrare din GET
$where = [];
$params = [];

if (!empty($_GET['marca'])) {
    $where[] = "V.marca LIKE ?";
    $params[] = '%' . $_GET['marca'] . '%';
}
if (!empty($_GET['model'])) {
    $where[] = "V.model LIKE ?";
    $params[] = '%' . $_GET['model'] . '%';
}
if (!empty($_GET['nrInmatriculare'])) {
    $where[] = "V.nrInmatriculare LIKE ?";
    $params[] = '%' . $_GET['nrInmatriculare'] . '%';
}
if (!empty($_GET['idc'])) {
    $where[] = "P.IDC = ?";
    $params[] = $_GET['idc'];
}

$whereSQL = $where ? "WHERE " . implode(" AND ", $where) : "";

// Vehicule filtrate
$sql = "
SELECT DISTINCT V.*, C.nume AS nume_client, C.prenume AS prenume_client
FROM Vehicul V
LEFT JOIN Programare P ON V.IDV = P.IDV
LEFT JOIN Client C ON P.IDC = C.IDC
$whereSQL
ORDER BY $sort $dir
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$vehicule = $stmt->fetchAll();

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
    <title>🚗 Vehicule</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        table input, select {
            width: 100%;
            box-sizing: border-box;
        }
    </style>
</head>
<body>
<p><a href="../dashboard_admin.php">⬅ Înapoi</a></p>
<h2>🚗 Gestionare Vehicule</h2>

<div style="display: flex; gap: 40px; align-items: flex-start;">
    <div style="flex: 1;">
        <h3>➕ Adaugă vehicul</h3>
        <form action="../../controllers/vehiculController.php" method="POST">
            <label>Marcă:</label><br>
            <input type="text" name="marca" required><br>

            <label>Model:</label><br>
            <input type="text" name="model" required><br>

            <label>Tip:</label><br>
            <input type="text" name="tip"><br>

            <label>Motor:</label><br>
            <input type="text" name="motor"><br>

            <label>Nr. Înmatriculare:</label><br>
            <input type="text" name="nrInmatriculare" required><br>

            <label>Serie Șasiu:</label><br>
            <input type="text" name="serieSasiu" required><br>

            <label>Client asociat:</label><br>
            <select name="idc" required>
                <option value="">-- Alege client --</option>
                <?php foreach ($clienti as $c): ?>
                    <option value="<?= $c['IDC'] ?>"><?= htmlspecialchars($c['nume'] . ' ' . $c['prenume']) ?></option>
                <?php endforeach; ?>
            </select><br><br>

            <button type="submit" name="action" value="add">Adaugă</button>
        </form>
    </div>

    <div style="flex: 1;">
        <h3>🔎 Filtrare vehicule</h3>
        <form method="GET">
            <label>Marcă:</label><br>
            <input type="text" name="marca" value="<?= $_GET['marca'] ?? '' ?>"><br>

            <label>Model:</label><br>
            <input type="text" name="model" value="<?= $_GET['model'] ?? '' ?>"><br>

            <label>Nr. Înmatriculare:</label><br>
            <input type="text" name="nrInmatriculare" value="<?= $_GET['nrInmatriculare'] ?? '' ?>"><br>

            <label>Client:</label><br>
            <select name="idc">
                <option value="">-- Oricare --</option>
                <?php foreach ($clienti as $c): ?>
                    <option value="<?= $c['IDC'] ?>" <?= ($_GET['idc'] ?? '') == $c['IDC'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['nume'] . ' ' . $c['prenume']) ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <button type="submit">Filtrează</button>
            <a href="vehicule.php"><button type="button">Resetează</button></a>
        </form>
    </div>
</div>

<hr>

<div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px; flex-wrap: wrap;">
    <div>
        <label for="searchInput">🔎 Căutare rapidă</label><br>
        <input type="text" id="searchInput" placeholder="Caută după orice câmp...">
    </div>

    <form action="exportXLS/export_vehicule_xls.php" method="post">
        <label>📤 Export XLSX</label><br>
        <button type="submit">⬇ Exportă</button>
    </form>

    <form action="importXLS/import_vehicule_xls.php" method="POST" enctype="multipart/form-data">
        <label>📥 Import XLSX</label><br>
        <input type="file" name="vehicule_file" accept=".xlsx" required>
        <button type="submit">Import</button>
    </form>
</div>

<table border="1" cellpadding="6">
    <thead>
        <tr>
            <th><?= sortLink('marca', 'Marcă', $sort, $dir) ?></th>
            <th><?= sortLink('model', 'Model', $sort, $dir) ?></th>
            <th><?= sortLink('tip', 'Tip', $sort, $dir) ?></th>
            <th><?= sortLink('motor', 'Motor', $sort, $dir) ?></th>
            <th><?= sortLink('nrInmatriculare', 'Nr. Înmatriculare', $sort, $dir) ?></th>
            <th><?= sortLink('serieSasiu', 'Serie Șasiu', $sort, $dir) ?></th>
            <th><?= sortLink('nume_client', 'Client', $sort, $dir) ?></th>
            <th>Acțiuni</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($vehicule as $v): ?>
            <tr>
                <form action="../../controllers/vehiculController.php" method="POST">
                    <td><input type="text" name="marca" value="<?= htmlspecialchars($v['marca']) ?>"></td>
                    <td><input type="text" name="model" value="<?= htmlspecialchars($v['model']) ?>"></td>
                    <td><input type="text" name="tip" value="<?= htmlspecialchars($v['tip']) ?>"></td>
                    <td><input type="text" name="motor" value="<?= htmlspecialchars($v['motor']) ?>"></td>
                    <td><input type="text" name="nrInmatriculare" value="<?= htmlspecialchars($v['nrInmatriculare']) ?>"></td>
                    <td><input type="text" name="serieSasiu" value="<?= htmlspecialchars($v['serieSasiu']) ?>"></td>
                    <td><?= $v['nume_client'] ? htmlspecialchars($v['nume_client'] . ' ' . $v['prenume_client']) : '—' ?></td>
                    <td>
                        <input type="hidden" name="idv" value="<?= $v['IDV'] ?>">
                        <button name="action" value="update">Salvează</button>
                        <button name="action" value="delete" onclick="return confirm('Ștergi acest vehicul?')">Șterge</button>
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
