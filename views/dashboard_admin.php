<?php
require_once '../includes/auth.php';
requireLogin();

if (!isAdmin()) {
    header("Location: dashboard_client.php");
    exit;
}

$nume = $_SESSION['user']['username'];
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Panou Administrator - Service Auto</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .admin-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 30px;
        }

        .admin-buttons a {
            background-color: #0066cc;
            color: white;
            padding: 12px 18px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            transition: 0.2s;
        }

        .admin-buttons a:hover {
            background-color: #004a99;
        }

        .admin-home {
            text-align: center;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
        }

        .admin-home img {
            max-width: 600px;
            width: 100%;
            margin-bottom: 20px;
        }

        .admin-home h3 {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h2>🔧 Bun venit, administrator <?= htmlspecialchars($nume) ?>!</h2>

    <div class="admin-buttons">
        <a href="admin/clienti.php">👥 Clienți</a>
        <a href="admin/vehicule.php">🚗 Vehicule</a>
        <a href="admin/programari.php">📅 Programări</a>
        <a href="admin/lucrari.php">🧾 Lucrări</a>
        <a href="admin/ateliere.php">🏢 Ateliere</a>
        <a href="admin/angajati.php">👨‍🔧 Angajați</a>
        <a href="admin/servicii.php">🛠 Servicii</a>
        <a href="admin/materiale.php">🔩 Materiale/Piese</a>
        <a href="admin/rapoarte.php">📊 Rapoarte</a>
        <a href="admin/grafice.php">📈 Grafice</a>
        <a href="admin/istoric_admin.php">📜 Istoric Admin</a>
        <a href="admin/istoric_client.php">📘 Istoric Clienți</a>
        <a href="../logout.php" style="background-color: #c0392b;">🚪 Deconectare</a>
    </div>

    <div class="admin-home">
        <img src="../assets/admin_home.jpg" alt="Admin Control Panel">
        <h3>Service Auto – Panou de Administrare</h3>
        <p>Administrează toate aspectele service-ului: clienți, vehicule, programări, lucrări, ateliere, angajați, servicii, materiale și personal.  
        Vizualizează rapoarte și statistici pentru o gestionare eficientă. Vizualizează istoricul site-ului</p>
    </div>
</body>
</html>
