<?php
require_once '../includes/auth.php';
requireLogin();
if (!isClient()) {
    header("Location: dashboard_admin.php");
    exit;
}
require_once '../includes/db.php';

$idc = $_SESSION['user']['IDC'] ?? $_SESSION['user']['id']; // În funcție de sesiune

// Vehiculele existente ale clientului
$stmtVeh = $pdo->prepare("
    SELECT * FROM Vehicul 
    WHERE IDV IN (
        SELECT IDV FROM Programare WHERE IDC = ?
    )
");
$stmtVeh->execute([$idc]);
$vehicule = $stmtVeh->fetchAll();

// Servicii
$servicii = $pdo->query("SELECT * FROM Serviciu ORDER BY nume")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Programare client</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .box { background: #fff; padding: 20px; border-radius: 8px; max-width: 700px; margin: auto; }
        .box label { font-weight: bold; display: block; margin-top: 15px; }
        .box input, .box select { width: 100%; padding: 8px; margin-top: 5px; }
        fieldset { margin-top: 15px; padding: 10px; border: 1px solid #ccc; }
        .orar-box { margin-top: 20px; background: #f9f9f9; padding: 10px; border-radius: 6px; }
        .orar-item { padding: 6px 8px; margin: 3px; border-radius: 5px; display: inline-block; }
        .liber { background: #28a745; color: white; }
        .ocupat { background: #dc3545; color: white; }
    </style>
</head>
<body>

<h2>📅 Programează un vehicul</h2>

<div class="box">
    <form method="POST" action="../controllers/clientProgramareController.php">
        <!-- Selectare vehicul -->
        <label>Selectați vehicul:</label>
        <select name="vehicul_select" id="vehicul_select" required>
            <option value="nou">-- Introduceți date autovehicul --</option>
            <?php foreach ($vehicule as $v): ?>
                <option value="<?= $v['IDV'] ?>"
                        data-marca="<?= $v['marca'] ?>"
                        data-model="<?= $v['model'] ?>"
                        data-tip="<?= $v['tip'] ?>"
                        data-motor="<?= $v['motor'] ?>"
                        data-serie="<?= $v['serieSasiu'] ?>"
                        data-nr="<?= $v['nrInmatriculare'] ?>">
                    <?= $v['marca'] . ' ' . $v['model'] . ' (' . $v['nrInmatriculare'] . ')' ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- Detalii vehicul -->
        <fieldset>
            <legend>Detalii vehicul</legend>
            <input type="hidden" name="idv" id="idvHidden">

            <label>Marcă:</label>
            <input type="text" name="marca" id="marca">

            <label>Model:</label>
            <input type="text" name="model" id="model">

            <label>Tip:</label>
            <input type="text" name="tip" id="tip">

            <label>Motor:</label>
            <input type="text" name="motor" id="motor">

            <label>Serie Șasiu:</label>
            <input type="text" name="serieSasiu" id="serieSasiu">

            <label>Nr. înmatriculare:</label>
            <input type="text" name="nrInmatriculare" id="nrInmatriculare">
        </fieldset>

        <!-- Serviciu -->
        <label>Serviciu:</label>
        <select name="ids" id="serviciu" required>
            <option value="">-- Alege serviciu --</option>
            <?php foreach ($servicii as $s): ?>
                <option value="<?= $s['IDS'] ?>"><?= $s['nume'] ?></option>
            <?php endforeach; ?>
        </select>

        <!-- Data -->
        <label>Dată programare:</label>
        <input type="date" name="data" id="data" required>

        <!-- Oră -->
        <label>Oră:</label>
        <select name="ora" id="oraSelect" required>
            <option value="">-- Selectează o oră --</option>
        </select>

        <!-- Orar disponibil -->
        <div class="orar-box" id="orarDisponibil">
            <p>🔎 Selectați serviciu și dată pentru a vedea orele disponibile.</p>
        </div>

        <br><button type="submit">📤 Trimite programare</button>
    </form>
</div>

<script>
const vehiculSelect = document.getElementById("vehicul_select");
const idvHidden = document.getElementById("idvHidden");

function toggleVehiculFields(disabled) {
    ['marca','model','tip','motor','serieSasiu','nrInmatriculare'].forEach(id => {
        const input = document.getElementById(id);
        input.disabled = disabled;
        if (!disabled) input.value = '';
    });
}

vehiculSelect.addEventListener("change", function () {
    const opt = this.options[this.selectedIndex];
    const isNou = this.value === 'nou';

    toggleVehiculFields(!isNou);

    if (!isNou) {
        document.getElementById('marca').value = opt.dataset.marca;
        document.getElementById('model').value = opt.dataset.model;
        document.getElementById('tip').value = opt.dataset.tip;
        document.getElementById('motor').value = opt.dataset.motor;
        document.getElementById('serieSasiu').value = opt.dataset.serie;
        document.getElementById('nrInmatriculare').value = opt.dataset.nr;
        idvHidden.value = this.value;
    } else {
        idvHidden.value = '';
    }
});

// Afișare intervale disponibile
const serviciu = document.getElementById("serviciu");
const dataInput = document.getElementById("data");
const orarBox = document.getElementById("orarDisponibil");
const oraSelect = document.getElementById("oraSelect");

function actualizeazaOre() {
    const ids = serviciu.value;
    const data = dataInput.value;

    if (!ids || !data) return;

    fetch(`../ajax/intervale_disponibile.php?ids=${ids}&data=${data}`)
        .then(res => res.json())
        .then(json => {
            orarBox.innerHTML = "";
            oraSelect.innerHTML = "<option value=''>-- Selectează o oră --</option>";

            json.forEach(o => {
                const span = document.createElement("span");
                span.className = "orar-item " + (o.status === 'Liber' ? 'liber' : 'ocupat');
                span.textContent = `${o.ora} - ${o.status}`;
                orarBox.appendChild(span);

                if (o.status === 'Liber') {
                    const opt = document.createElement("option");
                    opt.value = o.ora;
                    opt.textContent = o.ora;
                    oraSelect.appendChild(opt);
                }
            });
        });
}

serviciu.addEventListener("change", actualizeazaOre);
dataInput.addEventListener("change", actualizeazaOre);
</script>
</body>
</html>
