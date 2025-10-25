<?php
require_once '../../includes/auth.php';
requireLogin();
if (!isAdmin()) {
    header("Location: ../dashboard_client.php");
    exit;
}

require_once '../../includes/db.php';

$sortColoanePermise = ['IDA', 'nume', 'adresa'];
$sort = in_array($_GET['sort'] ?? '', $sortColoanePermise) ? $_GET['sort'] : 'nume';
$dir = ($_GET['dir'] ?? '') === 'desc' ? 'desc' : 'asc';

// Filtrare
$sql = "SELECT * FROM Atelier WHERE 1";
$params = [];

if (!empty($_GET['nume'])) {
    $sql .= " AND nume LIKE ?";
    $params[] = '%' . $_GET['nume'] . '%';
}
if (!empty($_GET['adresa'])) {
    $sql .= " AND adresa LIKE ?";
    $params[] = '%' . $_GET['adresa'] . '%';
}

$sql .= " ORDER BY $sort $dir";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ateliere = $stmt->fetchAll();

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
    <title>🏢 Ateliere</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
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

        table input, select {
            width: 100%;
            box-sizing: border-box;
        }
    </style>
</head>
<body>
<p><a href="../dashboard_admin.php">⬅ Înapoi</a></p>    

    <h2>🏢 Gestionare ateliere</h2>

    <div class="dual-form">
        <!-- ➕ Adaugă atelier -->
        <form action="../../controllers/atelierController.php" method="POST">
            <h3>➕ Adaugă atelier</h3>
            <label>Nume:</label><br>
            <input type="text" name="nume" required><br>

            <label>Adresă:</label><br>
            <input type="text" name="adresa"><br><br>

            <button type="submit" name="action" value="add">Adaugă</button>
        </form>

        <!-- 🔎 Filtrare -->
        <form method="GET">
            <h3>🔎 Filtrare ateliere</h3>
            <label>Nume:</label><br>
            <input type="text" name="nume" value="<?= $_GET['nume'] ?? '' ?>"><br>

            <label>Adresă:</label><br>
            <input type="text" name="adresa" value="<?= $_GET['adresa'] ?? '' ?>"><br><br>

            <button type="submit">Filtrează</button>
            <a href="ateliere.php"><button type="button">Resetează</button></a>
        </form>
    </div>

    <div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px; flex-wrap: wrap;">
    <div>
        <label for="searchInput">🔎 Căutare rapidă</label><br>
        <input type="text" id="searchInput" placeholder="Caută după orice câmp...">
    </div>

    <form action="exportXLS/export_ateliere_xls.php" method="post">
        <label>📤 Export XLSX</label><br>
        <button type="submit">⬇ Exportă</button>
    </form>

    <form action="importXLS/import_ateliere_xls.php" method="POST" enctype="multipart/form-data">
        <label>📥 Import XLSX</label><br>
        <input type="file" name="ateliere_file" accept=".xlsx" required>
        <button type="submit">Import</button>
    </form>
</div>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th><?= sortLink('IDA', 'ID', $sort, $dir) ?></th>
                <th><?= sortLink('nume', 'Nume', $sort, $dir) ?></th>
                <th><?= sortLink('adresa', 'Adresă', $sort, $dir) ?></th>
                <th>Acțiuni</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ateliere as $a): ?>
                <tr>
                    <td><?= htmlspecialchars($a['IDA']) ?></td>
                    <form action="../../controllers/atelierController.php" method="POST">
                        <td><input type="text" name="nume" value="<?= htmlspecialchars($a['nume']) ?>"></td>
                        <td><input type="text" name="adresa" value="<?= htmlspecialchars($a['adresa']) ?>"></td>
                        <td>
                            <input type="hidden" name="ida" value="<?= $a['IDA'] ?>">
                            <button type="submit" name="action" value="update">Salvează</button>
                            <button type="submit" name="action" value="delete" onclick="return confirm('Ștergi acest atelier?')">Șterge</button>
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
                if (input && input.value.toLowerCase().includes(term)) match = true;
                if (cell.textContent.toLowerCase().includes(term)) match = true;
            });
            row.style.display = match ? "" : "none";
        });
    });
    </script>

    
</body>
</html>
