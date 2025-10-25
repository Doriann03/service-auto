<?php
require_once '../../includes/auth.php';
requireLogin();
if (!isAdmin()) {
    header("Location: ../dashboard_client.php");
    exit;
}
require_once '../../includes/db.php';

// Sortare
$sortColoane = ['IDL', 'nume_client', 'telefon', 'marca', 'model', 'dataInitiala', 'dataFinala', 'pret', 'atelier'];
$sort = in_array($_GET['sort'] ?? '', $sortColoane) ? $_GET['sort'] : 'dataInitiala';
$dir = ($_GET['dir'] ?? '') === 'desc' ? 'desc' : 'asc';

// Filtrare
$sql = "
SELECT L.IDL, L.dataInitiala, L.dataFinala, L.pret, L.descriere,
       P.IDP, P.dataProg,
       C.nume AS nume_client, C.prenume, C.telefon,
       V.marca, V.model, V.nrInmatriculare,
       A.nume AS atelier
FROM Lucrare L
JOIN Programare P ON L.IDP = P.IDP
JOIN Client C ON P.IDC = C.IDC
JOIN Vehicul V ON P.IDV = V.IDV
JOIN Atelier A ON L.IDA = A.IDA
WHERE 1
";
$params = [];

if (!empty($_GET['nume'])) {
    $sql .= " AND C.nume LIKE ?";
    $params[] = '%' . $_GET['nume'] . '%';
}
if (!empty($_GET['telefon'])) {
    $sql .= " AND C.telefon LIKE ?";
    $params[] = '%' . $_GET['telefon'] . '%';
}
if (!empty($_GET['marca'])) {
    $sql .= " AND V.marca LIKE ?";
    $params[] = '%' . $_GET['marca'] . '%';
}
if (!empty($_GET['atelier'])) {
    $sql .= " AND A.nume LIKE ?";
    $params[] = '%' . $_GET['atelier'] . '%';
}

$sql .= " ORDER BY $sort $dir";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$lucrari = $stmt->fetchAll();

// Programări fără lucrare
$programari = $pdo->query("
    SELECT P.IDP, P.dataProg, S.durata_estimata, S.nume AS serviciu, A.nume AS atelier,
           C.nume, C.prenume, C.telefon
    FROM Programare P
    JOIN Prog_Serv PS ON P.IDP = PS.IDP
    JOIN Serviciu S ON PS.IDS = S.IDS
    JOIN Atelier A ON S.IDA = A.IDA
    JOIN Client C ON P.IDC = C.IDC
    WHERE NOT EXISTS (SELECT 1 FROM Lucrare L WHERE L.IDP = P.IDP)
    ORDER BY P.dataProg ASC
")->fetchAll();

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
    <title>🧾 Lucrări și programări</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        .modal {
            display: none;
            position: fixed;
            background-color: rgba(0,0,0,0.6);
            top: 0; left: 0; width: 100%; height: 100%;
            justify-content: center; align-items: center;
        }
        .modal-content {
            background-color: white;
            padding: 20px;
            width: 400px;
            border-radius: 10px;
        }

        .filter-form {
            background: #f8f8f8;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .filter-form label {
            display: block;
            margin-top: 5px;
        }

        .filter-form input {
            width: 250px;
        }
    </style>
</head>
<body>

<p><a href="../dashboard_admin.php">⬅ Înapoi</a></p>

<h2>🧾 Filtrare lucrări</h2>
<form method="GET" class="filter-form">
    <label>Nume client:</label>
    <input type="text" name="nume" value="<?= $_GET['nume'] ?? '' ?>">

    <label>Telefon:</label>
    <input type="text" name="telefon" value="<?= $_GET['telefon'] ?? '' ?>">

    <label>Marcă vehicul:</label>
    <input type="text" name="marca" value="<?= $_GET['marca'] ?? '' ?>">

    <label>Atelier:</label>
    <input type="text" name="atelier" value="<?= $_GET['atelier'] ?? '' ?>">

    <br><br>
    <button type="submit">Filtrează</button>
    <a href="lucrari.php"><button type="button">Resetează</button></a>
</form>

<h3>🔍 Caută rapid în lucrări:</h3>
<input type="text" id="searchInput" placeholder="Caută după orice câmp...">

<div style="margin: 20px 0;">
    <form action="exportXLS/export_lucrari_xls.php" method="post">
        <button type="submit">⬇ Exportă lucrările în XLSX</button>
    </form>
</div>


<h2>📋 Lucrări existente</h2>
<table border="1" cellpadding="6">
    <thead>
        <tr>
            <th><?= sortLink('IDL', 'ID', $sort, $dir) ?></th>
            <th><?= sortLink('nume_client', 'Client', $sort, $dir) ?></th>
            <th><?= sortLink('telefon', 'Telefon', $sort, $dir) ?></th>
            <th><?= sortLink('marca', 'Vehicul', $sort, $dir) ?></th>
            <th><?= sortLink('dataInitiala', 'Început', $sort, $dir) ?></th>
            <th><?= sortLink('dataFinala', 'Final', $sort, $dir) ?></th>
            <th><?= sortLink('pret', 'Preț', $sort, $dir) ?></th>
            <th>Descriere</th>
            <th><?= sortLink('atelier', 'Atelier', $sort, $dir) ?></th>
            <th>Acțiuni</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lucrari as $l): ?>
            <tr>
                <form action="../../controllers/lucrariController.php" method="POST">
                    <td><?= $l['IDL'] ?></td>
                    <td><?= htmlspecialchars($l['nume_client'] . ' ' . $l['prenume']) ?></td>
                    <td>📞 <?= htmlspecialchars($l['telefon'] ?: '—') ?></td>
                    <td><?= htmlspecialchars("{$l['marca']} {$l['model']} ({$l['nrInmatriculare']})") ?></td>
                    <td><input type="datetime-local" name="dataInitiala" value="<?= date('Y-m-d\TH:i', strtotime($l['dataInitiala'])) ?>" required></td>
                    <td><input type="datetime-local" name="dataFinala" value="<?= $l['dataFinala'] ? date('Y-m-d\TH:i', strtotime($l['dataFinala'])) : '' ?>"></td>
                    <td><input type="number" name="pret" step="0.01" value="<?= $l['pret'] ?>" required></td>
                    <td><textarea name="descriere" rows="2" cols="20"><?= htmlspecialchars($l['descriere']) ?></textarea></td>
                    <td><?= htmlspecialchars($l['atelier']) ?></td>
                    <td>
                        <input type="hidden" name="idl" value="<?= $l['IDL'] ?>">
                        <button type="submit" name="action" value="update">Salvează</button>
                        <button type="submit" name="action" value="delete" onclick="return confirm('Ștergi această lucrare?')">Șterge</button>
                    </td>
                </form>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<hr>

<h2>📅 Programări fără lucrare</h2>
<table border="1" cellpadding="6">
    <thead>
        <tr>
            <th>IDP</th><th>Dată</th><th>Serviciu</th><th>Atelier</th><th>Client</th><th>Acțiuni</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($programari as $p): ?>
            <tr>
                <td><?= $p['IDP'] ?></td>
                <td><?= $p['dataProg'] ?></td>
                <td><?= htmlspecialchars($p['serviciu']) ?></td>
                <td><?= htmlspecialchars($p['atelier']) ?></td>
                <td><?= htmlspecialchars($p['nume'] . ' ' . $p['prenume']) ?><br>📞 <?= htmlspecialchars($p['telefon']) ?></td>
                <td><button onclick="deschideModal(<?= $p['IDP'] ?>, '<?= $p['dataProg'] ?>', <?= $p['durata_estimata'] ?>)">Creează lucrare</button></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Modal creare lucrare -->
<div id="modalLucrare" class="modal">
    <div class="modal-content">
        <h3>Creează lucrare</h3>
        <form action="../../controllers/lucrariController.php" method="POST">
            <input type="hidden" name="action" value="create_from_programare">
            <input type="hidden" name="idp" id="modal_idp">
            <label>Dată început: <input type="datetime-local" name="dataInitiala" id="modal_dataStart" required></label><br><br>
            <label>Dată finală: <input type="datetime-local" name="dataFinala" id="modal_dataFinal"></label><br><br>
            <label>Preț: <input type="number" name="pret" step="0.01" required></label><br><br>
            <label>Descriere:<br><textarea name="descriere" rows="3" cols="40" required></textarea></label><br><br>
            <button type="submit">Salvează</button>
            <button type="button" onclick="inchideModal()">Anulează</button>
        </form>
    </div>
</div>

<script>
    function deschideModal(idp, dataProg, durata) {
        const start = new Date(dataProg);
        const end = new Date(start.getTime() + durata * 60000);

        document.getElementById("modal_idp").value = idp;
        document.getElementById("modal_dataStart").value = start.toISOString().slice(0, 16);
        document.getElementById("modal_dataFinal").value = end.toISOString().slice(0, 16);
        document.getElementById("modalLucrare").style.display = 'flex';
    }

    function inchideModal() {
        document.getElementById("modalLucrare").style.display = 'none';
    }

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
