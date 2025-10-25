<?php
require_once '../../includes/auth.php';
requireLogin();
if (!isAdmin()) {
    header("Location: ../dashboard_client.php");
    exit;
}
require_once '../../includes/db.php';

// Dropdown-uri pentru adăugare
$clienti = $pdo->query("SELECT IDC, nume, prenume FROM Client ORDER BY nume")->fetchAll();
$vehicule = $pdo->query("SELECT IDV, marca, model, nrInmatriculare FROM Vehicul ORDER BY marca")->fetchAll();
$servicii = $pdo->query("SELECT IDS, nume FROM Serviciu ORDER BY nume")->fetchAll();

// Sortare
$sortColoane = ['nume_client', 'marca', 'serviciu', 'dataProg', 'status'];
$sort = in_array($_GET['sort'] ?? '', $sortColoane) ? $_GET['sort'] : 'dataProg';
$dir = ($_GET['dir'] ?? '') === 'asc' ? 'asc' : 'desc';

// Filtrare
$sql = "
SELECT P.IDP, P.dataProg, P.status,
       C.nume AS nume_client, C.prenume,
       V.marca, V.model, V.nrInmatriculare,
       S.nume AS serviciu
FROM Programare P
JOIN Client C ON P.IDC = C.IDC
JOIN Vehicul V ON P.IDV = V.IDV
JOIN Prog_Serv PS ON P.IDP = PS.IDP
JOIN Serviciu S ON PS.IDS = S.IDS
WHERE 1
";
$params = [];

if (!empty($_GET['nume'])) {
    $sql .= " AND C.nume LIKE ?";
    $params[] = "%" . $_GET['nume'] . "%";
}
if (!empty($_GET['marca'])) {
    $sql .= " AND V.marca LIKE ?";
    $params[] = "%" . $_GET['marca'] . "%";
}
if (!empty($_GET['serviciu'])) {
    $sql .= " AND S.nume LIKE ?";
    $params[] = "%" . $_GET['serviciu'] . "%";
}
if (!empty($_GET['status'])) {
    $sql .= " AND P.status = ?";
    $params[] = $_GET['status'];
}

$sql .= " ORDER BY $sort $dir";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$programari = $stmt->fetchAll();

function sortLink($col, $label, $sort, $dir) {
    $newDir = ($col === $sort && $dir === 'asc') ? 'desc' : 'asc';
    $icon = ($col === $sort) ? ($dir === 'asc' ? ' 🔼' : ' 🔽') : '';
    $query = $_GET;
    $query['sort'] = $col;
    $query['dir'] = $newDir;
    return '<a href="?' . http_build_query($query) . '">' . $label . $icon . '</a>';
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>📅 Programări</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        form.filter, form.adaugare {
            margin-bottom: 20px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
        }
        form label {
            display: block;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <p><a href="../dashboard_admin.php">⬅ Înapoi</a></p>

    <div style="display: flex; gap: 40px; align-items: flex-start;">
    <div style="flex: 1;">
        <h2>📅 Adaugă programare</h2>
        <form class="adaugare" action="../../controllers/programareController.php" method="POST">
            <label>Client:</label>
            <select name="idc" required>
                <option value="">-- Alege client --</option>
                <?php foreach ($clienti as $c): ?>
                    <option value="<?= $c['IDC'] ?>"><?= htmlspecialchars($c['nume'] . ' ' . $c['prenume']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Vehicul:</label>
            <select name="idv" required>
                <option value="">-- Alege vehicul --</option>
                <?php foreach ($vehicule as $v): ?>
                    <option value="<?= $v['IDV'] ?>"><?= htmlspecialchars("{$v['marca']} {$v['model']} ({$v['nrInmatriculare']})") ?></option>
                <?php endforeach; ?>
            </select>

            <label>Serviciu:</label>
            <select name="ids" required>
                <option value="">-- Alege serviciu --</option>
                <?php foreach ($servicii as $s): ?>
                    <option value="<?= $s['IDS'] ?>"><?= htmlspecialchars($s['nume']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Dată și oră programare:</label>
            <input type="datetime-local" name="dataProg" required>
            <br><br>
            <button type="submit" name="action" value="add">Adaugă</button>
        </form>
    </div>

    <div style="flex: 1;">
        <h2>🔍 Filtrare programări</h2>
        <form method="GET" class="filter">
            <label>Nume client:</label>
            <input type="text" name="nume" value="<?= $_GET['nume'] ?? '' ?>">

            <label>Marcă vehicul:</label>
            <input type="text" name="marca" value="<?= $_GET['marca'] ?? '' ?>">

            <label>Serviciu:</label>
            <input type="text" name="serviciu" value="<?= $_GET['serviciu'] ?? '' ?>">

            <label>Status:</label>
            <select name="status">
                <option value="">-- Toate --</option>
                <option value="Programat" <?= ($_GET['status'] ?? '') === 'Programat' ? 'selected' : '' ?>>Programat</option>
                <option value="In lucru" <?= ($_GET['status'] ?? '') === 'In lucru' ? 'selected' : '' ?>>In lucru</option>
                <option value="Finalizat" <?= ($_GET['status'] ?? '') === 'Finalizat' ? 'selected' : '' ?>>Finalizat</option>
                <option value="Anulat" <?= ($_GET['status'] ?? '') === 'Anulat' ? 'selected' : '' ?>>Anulat</option>
            </select>
            <br><br>
            <button type="submit">Filtrează</button>
            <a href="programari.php"><button type="button">Resetează</button></a>
        </form>
    </div>
</div>

<div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px; flex-wrap: wrap;">
    <div>
        <label for="searchInput">🔎 Căutare rapidă</label><br>
        <input type="text" id="searchInput" placeholder="Caută după orice câmp...">
    </div>

    <form action="exportXLS/export_programari_xls.php" method="post">
        <label>📤 Export XLSX</label><br>
        <button type="submit">⬇ Exportă</button>
    </form>

    <form action="importXLS/import_programari_xls.php" method="POST" enctype="multipart/form-data">
        <label>📥 Import XLSX</label><br>
        <input type="file" name="programari_file" accept=".xlsx" required>
        <button type="submit">Import</button>
    </form>
</div>


    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th><?= sortLink('nume_client', 'Client', $sort, $dir) ?></th>
                <th><?= sortLink('marca', 'Vehicul', $sort, $dir) ?></th>
                <th><?= sortLink('serviciu', 'Serviciu', $sort, $dir) ?></th>
                <th><?= sortLink('dataProg', 'Dată', $sort, $dir) ?></th>
                <th><?= sortLink('status', 'Status', $sort, $dir) ?></th>
                <th>Acțiuni</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($programari as $p): ?>
                <tr>
                    <form action="../../controllers/programareController.php" method="POST">
                        <td><?= htmlspecialchars($p['nume_client'] . ' ' . $p['prenume']) ?></td>
                        <td><?= htmlspecialchars("{$p['marca']} {$p['model']} ({$p['nrInmatriculare']})") ?></td>
                        <td><?= htmlspecialchars($p['serviciu']) ?></td>
                        <td><input type="datetime-local" name="dataProg" value="<?= date('Y-m-d\TH:i', strtotime($p['dataProg'])) ?>" required></td>
                        <td>
                            <select name="status">
                                <option <?= $p['status'] === 'Programat' ? 'selected' : '' ?>>Programat</option>
                                <option <?= $p['status'] === 'In lucru' ? 'selected' : '' ?>>In lucru</option>
                                <option <?= $p['status'] === 'Finalizat' ? 'selected' : '' ?>>Finalizat</option>
                                <option <?= $p['status'] === 'Anulat' ? 'selected' : '' ?>>Anulat</option>
                            </select>
                        </td>
                        <td>
                            <input type="hidden" name="idp" value="<?= $p['IDP'] ?>">
                            <button name="action" value="update">Salvează</button>
                            <button name="action" value="delete" onclick="return confirm('Ștergi această programare?')">Șterge</button>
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
