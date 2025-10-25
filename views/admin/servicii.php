<?php
require_once '../../includes/auth.php';
requireLogin();
if (!isAdmin()) {
    header("Location: ../dashboard_client.php");
    exit;
}

require_once '../../includes/db.php';

$coloanePermise = ['nume', 'descriere', 'durata_estimata', 'nume_atelier'];
$sort = in_array($_GET['sort'] ?? '', $coloanePermise) ? $_GET['sort'] : 'nume';
$dir = ($_GET['dir'] ?? '') === 'desc' ? 'desc' : 'asc';

// Filtrare
$where = [];
$params = [];

if (!empty($_GET['nume'])) {
    $where[] = "S.nume LIKE ?";
    $params[] = '%' . $_GET['nume'] . '%';
}
if (!empty($_GET['durata_min'])) {
    $where[] = "S.durata_estimata >= ?";
    $params[] = $_GET['durata_min'];
}
if (!empty($_GET['durata_max'])) {
    $where[] = "S.durata_estimata <= ?";
    $params[] = $_GET['durata_max'];
}
if (!empty($_GET['atelier'])) {
    $where[] = "S.IDA = ?";
    $params[] = $_GET['atelier'];
}

$whereSQL = $where ? "WHERE " . implode(" AND ", $where) : "";

// Query
$sql = "SELECT S.*, A.nume AS nume_atelier FROM Serviciu S 
        LEFT JOIN Atelier A ON S.IDA = A.IDA 
        $whereSQL ORDER BY $sort $dir";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$servicii = $stmt->fetchAll();

// Ateliere pentru dropdown
$ateliere = $pdo->query("SELECT IDA, nume FROM Atelier")->fetchAll();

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
    <title>🛠 Servicii</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>

<p><a href="../dashboard_admin.php">⬅ Înapoi</a></p>
<h2>🛠 Gestionare servicii</h2>

<!-- Formulare adaugare și filtrare -->
<div style="display: flex; gap: 40px; align-items: flex-start;">
    <!-- ➕ -->
    <div style="flex: 1;">
        <h3>➕ Adaugă serviciu</h3>
        <form action="../../controllers/serviciuController.php" method="POST">
            <label>Denumire:</label><br>
            <input type="text" name="nume" required><br>

            <label>Descriere:</label><br>
            <textarea name="descriere" rows="2" cols="40"></textarea><br>

            <label>Durată estimată (minute):</label><br>
            <input type="number" name="durata" required><br>

            <label>Atelier:</label><br>
            <select name="ida" required>
                <?php foreach ($ateliere as $a): ?>
                    <option value="<?= $a['IDA'] ?>"><?= htmlspecialchars($a['nume']) ?></option>
                <?php endforeach; ?>
            </select><br><br>

            <button type="submit" name="action" value="add">Adaugă</button>
        </form>
    </div>

    <!-- 🔎 -->
    <div style="flex: 1;">
        <h3>🔎 Filtrare servicii</h3>
        <form method="GET">
            <label>Denumire:</label><br>
            <input type="text" name="nume" value="<?= $_GET['nume'] ?? '' ?>"><br>

            <label>Durată minimă:</label><br>
            <input type="number" name="durata_min" value="<?= $_GET['durata_min'] ?? '' ?>"><br>

            <label>Durată maximă:</label><br>
            <input type="number" name="durata_max" value="<?= $_GET['durata_max'] ?? '' ?>"><br>

            <label>Atelier:</label><br>
            <select name="atelier">
                <option value="">-- Oricare --</option>
                <?php foreach ($ateliere as $a): ?>
                    <option value="<?= $a['IDA'] ?>" <?= (($_GET['atelier'] ?? '') == $a['IDA']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($a['nume']) ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <button type="submit">Filtrează</button>
            <a href="servicii.php"><button type="button">Resetează</button></a>
        </form>
    </div>
</div>

<hr>

<!-- Căutare, export, import -->
<div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px; flex-wrap: wrap;">
    <div>
        <label for="searchInput">🔎 Căutare rapidă</label><br>
        <input type="text" id="searchInput" placeholder="Caută după orice câmp...">
    </div>

    <form action="exportXLS/export_servicii_xls.php" method="post">
        <label>📤 Export XLSX</label><br>
        <button type="submit">⬇ Exportă</button>
    </form>

    <form action="importXLS/import_servicii_xls.php" method="POST" enctype="multipart/form-data">
        <label>📥 Import XLSX</label><br>
        <input type="file" name="servicii_file" accept=".xlsx" required>
        <button type="submit">Import</button>
    </form>
</div>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th><?= sortLink('nume', 'Denumire', $sort, $dir) ?></th>
            <th><?= sortLink('descriere', 'Descriere', $sort, $dir) ?></th>
            <th><?= sortLink('durata_estimata', 'Durată', $sort, $dir) ?></th>
            <th><?= sortLink('nume_atelier', 'Atelier', $sort, $dir) ?></th>
            <th>Acțiuni</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($servicii as $s): ?>
            <tr>
                <form action="../../controllers/serviciuController.php" method="POST">
                    <td><input type="text" name="nume" value="<?= htmlspecialchars($s['nume']) ?>"></td>
                    <td><textarea name="descriere"><?= htmlspecialchars($s['descriere']) ?></textarea></td>
                    <td><input type="number" name="durata" value="<?= $s['durata_estimata'] ?>"></td>
                    <td>
                        <select name="ida">
                            <?php foreach ($ateliere as $a): ?>
                                <option value="<?= $a['IDA'] ?>" <?= $a['IDA'] == $s['IDA'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($a['nume']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <input type="hidden" name="ids" value="<?= $s['IDS'] ?>">
                        <button type="submit" name="action" value="update">Salvează</button>
                        <button type="submit" name="action" value="delete" onclick="return confirm('Ștergi acest serviciu?')">Șterge</button>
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
            const textarea = cell.querySelector("textarea");
            const select = cell.querySelector("select");
            if (input && input.value.toLowerCase().includes(term)) match = true;
            if (textarea && textarea.value.toLowerCase().includes(term)) match = true;
            if (select && select.options[select.selectedIndex].text.toLowerCase().includes(term)) match = true;
            if (cell.textContent.toLowerCase().includes(term)) match = true;
        });
        row.style.display = match ? "" : "none";
    });
});
</script>

</body>
</html>
