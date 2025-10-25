<?php
require_once '../../includes/auth.php';
requireLogin();
if (!isAdmin()) {
    header("Location: ../dashboard_client.php");
    exit;
}
require_once '../../includes/db.php';

// Coloane permise pentru sortare
$sortColoanePermise = ['IDC', 'nume', 'prenume', 'telefon', 'email', 'username', 'tipUtilizator'];
$sort = in_array($_GET['sort'] ?? '', $sortColoanePermise) ? $_GET['sort'] : 'nume';
$dir = ($_GET['dir'] ?? '') === 'desc' ? 'desc' : 'asc';

// Filtrare
$sql = "SELECT * FROM Client WHERE 1";
$params = [];

if (!empty($_GET['nume'])) {
    $sql .= " AND nume LIKE ?";
    $params[] = '%' . $_GET['nume'] . '%';
}
if (!empty($_GET['prenume'])) {
    $sql .= " AND prenume LIKE ?";
    $params[] = '%' . $_GET['prenume'] . '%';
}
if (!empty($_GET['telefon'])) {
    $sql .= " AND telefon LIKE ?";
    $params[] = '%' . $_GET['telefon'] . '%';
}
if (!empty($_GET['tipUtilizator'])) {
    $sql .= " AND tipUtilizator = ?";
    $params[] = $_GET['tipUtilizator'];
}

$sql .= " ORDER BY $sort $dir";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$clienti = $stmt->fetchAll();

function sortLink($coloana, $eticheta, $sort, $dir)
{
    $nouDir = ($sort === $coloana && $dir === 'asc') ? 'desc' : 'asc';
    $icon = '';
    if ($sort === $coloana) {
        $icon = $dir === 'asc' ? ' 🔼' : ' 🔽';
    }

    $query = $_GET;
    $query['sort'] = $coloana;
    $query['dir'] = $nouDir;
    $link = '?' . http_build_query($query);

    return "<a href=\"$link\">$eticheta$icon</a>";
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>👥 Clienți</title>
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

        .dual-form form label {
            font-weight: bold;
        }

        .dual-form form input,
        .dual-form form select {
            margin-bottom: 10px;
        }

        table a {
            text-decoration: none;
            color: black;
            font-weight: bold;
        }

        table a:hover {
            color: blue;
        }
    </style>
</head>
<body>

    <p><a href="../dashboard_admin.php">⬅ Înapoi</a></p>
    <h2>👥 Gestionare Clienți</h2>

    <div class="dual-form">
        <!-- ➕ Adaugă client -->
        <form action="../../controllers/clientController.php" method="POST">
            <h3>➕ Adaugă client</h3>
            <label>Nume:</label><br>
            <input type="text" name="nume" required><br>

            <label>Prenume:</label><br>
            <input type="text" name="prenume" required><br>

            <label>Telefon:</label><br>
            <input type="text" name="telefon"><br>

            <label>Email:</label><br>
            <input type="email" name="email"><br>

            <label>Username:</label><br>
            <input type="text" name="username" required><br>

            <label>Parolă:</label><br>
            <input type="password" name="password" required><br>

            <label>Tip utilizator:</label><br>
            <select name="tipUtilizator" required>
                <option value="Client">Client</option>
                <option value="Admin">Admin</option>
            </select><br><br>

            <button type="submit" name="action" value="add">Adaugă</button>
        </form>

        <!-- 🔎 Filtrare -->
        <form method="GET">
            <h3>🔎 Filtrare clienți</h3>
            <label>Nume:</label><br>
            <input type="text" name="nume" value="<?= $_GET['nume'] ?? '' ?>"><br>

            <label>Prenume:</label><br>
            <input type="text" name="prenume" value="<?= $_GET['prenume'] ?? '' ?>"><br>

            <label>Telefon:</label><br>
            <input type="text" name="telefon" value="<?= $_GET['telefon'] ?? '' ?>"><br>

            <label>Tip utilizator:</label><br>
            <select name="tipUtilizator">
                <option value="">--Orice--</option>
                <option value="Client" <?= ($_GET['tipUtilizator'] ?? '') === 'Client' ? 'selected' : '' ?>>Client</option>
                <option value="Admin" <?= ($_GET['tipUtilizator'] ?? '') === 'Admin' ? 'selected' : '' ?>>Admin</option>
            </select><br><br>

            <button type="submit">Filtrează</button>
            <a href="clienti.php"><button type="button">Resetează</button></a>
        </form>
    </div>
    </div>

<div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px; flex-wrap: wrap;">
    <div>
        <label for="searchInput">🔎 Căutare rapidă</label><br>
        <input type="text" id="searchInput" placeholder="Caută după orice câmp...">
    </div>

    <form action="exportXLS/export_clienti_xls.php" method="post">
        <label>📤 Export XLSX</label><br>
        <button type="submit">⬇ Exportă</button>
    </form>

    <form action="importXLS/import_clienti_xls.php" method="POST" enctype="multipart/form-data">
        <label>📥 Import XLSX</label><br>
        <input type="file" name="clienti_file" accept=".xlsx" required>
        <button type="submit">Import</button>
    </form>
</div>


    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th><?= sortLink('IDC', 'ID', $sort, $dir) ?></th>
                <th><?= sortLink('nume', 'Nume', $sort, $dir) ?></th>
                <th><?= sortLink('prenume', 'Prenume', $sort, $dir) ?></th>
                <th><?= sortLink('telefon', 'Telefon', $sort, $dir) ?></th>
                <th><?= sortLink('email', 'Email', $sort, $dir) ?></th>
                <th><?= sortLink('username', 'Username', $sort, $dir) ?></th>
                <th><?= sortLink('tipUtilizator', 'Tip', $sort, $dir) ?></th>
                <th>Acțiuni</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clienti as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['IDC']) ?></td>
                    <form action="../../controllers/clientController.php" method="POST">
                        <td><input type="text" name="nume" value="<?= htmlspecialchars($c['nume']) ?>"></td>
                        <td><input type="text" name="prenume" value="<?= htmlspecialchars($c['prenume']) ?>"></td>
                        <td><input type="text" name="telefon" value="<?= htmlspecialchars($c['telefon']) ?>"></td>
                        <td><input type="email" name="email" value="<?= htmlspecialchars($c['email']) ?>"></td>
                        <td><input type="text" name="username" value="<?= htmlspecialchars($c['username']) ?>" required></td>
                        <td>
                            <select name="tipUtilizator">
                                <option value="Client" <?= $c['tipUtilizator'] === 'Client' ? 'selected' : '' ?>>Client</option>
                                <option value="Admin" <?= $c['tipUtilizator'] === 'Admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </td>
                        <td>
                            <input type="hidden" name="idc" value="<?= $c['IDC'] ?>">
                            <button type="submit" name="action" value="update">Salvează</button>
                            <button type="submit" name="action" value="delete" onclick="return confirm('Ștergi acest client?')">Șterge</button>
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
