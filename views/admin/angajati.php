<?php
require_once '../../includes/auth.php';
requireLogin();
if (!isAdmin()) {
    header("Location: ../dashboard_client.php");
    exit;
}
require_once '../../includes/db.php';

// Coloane permise pentru sortare
$sortColoanePermise = ['IDAngajat', 'nume', 'prenume', 'functie', 'atelier'];
$sort = in_array($_GET['sort'] ?? '', $sortColoanePermise) ? $_GET['sort'] : 'nume';
$dir = ($_GET['dir'] ?? '') === 'desc' ? 'desc' : 'asc';

// Citim ateliere pentru dropdown
$ateliere = $pdo->query("SELECT IDA, nume FROM Atelier")->fetchAll();

// Filtrare
$sql = "
    SELECT A.IDAngajat, A.nume, A.prenume, A.functie, A.IDA, AT.nume AS atelier
    FROM Angajat A
    LEFT JOIN Atelier AT ON A.IDA = AT.IDA
    WHERE 1
";
$params = [];

if (!empty($_GET['nume'])) {
    $sql .= " AND A.nume LIKE ?";
    $params[] = '%' . $_GET['nume'] . '%';
}
if (!empty($_GET['prenume'])) {
    $sql .= " AND A.prenume LIKE ?";
    $params[] = '%' . $_GET['prenume'] . '%';
}
if (!empty($_GET['functie'])) {
    $sql .= " AND A.functie LIKE ?";
    $params[] = '%' . $_GET['functie'] . '%';
}
if (!empty($_GET['atelier'])) {
    $sql .= " AND AT.nume LIKE ?";
    $params[] = '%' . $_GET['atelier'] . '%';
}

$sql .= " ORDER BY $sort $dir";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$angajati = $stmt->fetchAll();

function sortLink($coloana, $eticheta, $sort, $dir)
{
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
    <title>👨‍🔧 Angajați</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        table input, select {
            width: 100%;
            box-sizing: border-box;
        }

        .dual-form {
            display: flex;
            gap: 40px;
            align-items: flex-start;
            margin-bottom: 30px;
        }

        .dual-form form {
            border: 1px solid #ccc;
            padding: 15px;
            border-radius: 10px;
            background: #f9f9f9;
        }
    </style>
</head>
<body>
    <p><a href="../dashboard_admin.php">⬅ Înapoi</a></p>
    <h2>👨‍🔧 Gestionare angajați</h2>

    <div class="dual-form">
        <!-- Formular adaugare -->
        <form action="../../controllers/angajatController.php" method="POST">
            <h3>➕ Adaugă angajat</h3>
            <label>Nume:</label><br>
            <input type="text" name="nume" required><br>

            <label>Prenume:</label><br>
            <input type="text" name="prenume" required><br>

            <label>Funcție:</label><br>
            <input type="text" name="functie"><br>

            <label>Atelier:</label><br>
            <select name="ida">
                <?php foreach ($ateliere as $a): ?>
                    <option value="<?= $a['IDA'] ?>"><?= htmlspecialchars($a['nume']) ?></option>
                <?php endforeach; ?>
            </select><br><br>

            <button type="submit" name="action" value="add">Adaugă</button>
        </form>

        <!-- Formular filtrare -->
        <form method="GET">
            <h3>🔎 Filtrare angajați</h3>
            <label>Nume:</label><br>
            <input type="text" name="nume" value="<?= $_GET['nume'] ?? '' ?>"><br>

            <label>Prenume:</label><br>
            <input type="text" name="prenume" value="<?= $_GET['prenume'] ?? '' ?>"><br>

            <label>Funcție:</label><br>
            <input type="text" name="functie" value="<?= $_GET['functie'] ?? '' ?>"><br>

            <label>Atelier:</label><br>
            <input type="text" name="atelier" value="<?= $_GET['atelier'] ?? '' ?>"><br><br>

            <button type="submit">Filtrează</button>
            <a href="angajati.php"><button type="button">Resetează</button></a>
        </form>
    </div>

    <div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px; flex-wrap: wrap;">
    <div>
        <label for="searchInput">🔎 Căutare rapidă</label><br>
        <input type="text" id="searchInput" placeholder="Caută după orice câmp...">
    </div>

    <form action="exportXLS/export_angajati_xls.php" method="post">
        <label>📤 Export XLSX</label><br>
        <button type="submit">⬇ Exportă</button>
    </form>

    <form action="importXLS/import_angajati_xls.php" method="POST" enctype="multipart/form-data">
        <label>📥 Import XLSX</label><br>
        <input type="file" name="angajati_file" accept=".xlsx" required>
        <button type="submit">Import</button>
    </form>
    </div>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th><?= sortLink('IDAngajat', 'ID', $sort, $dir) ?></th>
                <th><?= sortLink('nume', 'Nume', $sort, $dir) ?></th>
                <th><?= sortLink('prenume', 'Prenume', $sort, $dir) ?></th>
                <th><?= sortLink('functie', 'Funcție', $sort, $dir) ?></th>
                <th><?= sortLink('atelier', 'Atelier', $sort, $dir) ?></th>
                <th>Acțiuni</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($angajati as $ang): ?>
                <tr>
                    <td><?= htmlspecialchars($ang['IDAngajat']) ?></td>
                    <form action="../../controllers/angajatController.php" method="POST">
                        <td><input type="text" name="nume" value="<?= htmlspecialchars($ang['nume']) ?>"></td>
                        <td><input type="text" name="prenume" value="<?= htmlspecialchars($ang['prenume']) ?>"></td>
                        <td><input type="text" name="functie" value="<?= htmlspecialchars($ang['functie']) ?>"></td>
                        <td>
                            <select name="ida">
                                <?php foreach ($ateliere as $a): ?>
                                    <option value="<?= $a['IDA'] ?>" <?= $a['IDA'] == $ang['IDA'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($a['nume']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <input type="hidden" name="idAngajat" value="<?= $ang['IDAngajat'] ?>">
                            <button type="submit" name="action" value="update">Salvează</button>
                            <button type="submit" name="action" value="delete" onclick="return confirm('Ștergi acest angajat?')">Șterge</button>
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
