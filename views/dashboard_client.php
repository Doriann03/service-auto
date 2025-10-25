<?php
require_once '../includes/auth.php';
requireLogin();
if (!isClient()) {
    header("Location: dashboard_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>🏠 Panou Client</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .nav-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .nav-buttons a {
            text-align: center;
            padding: 12px 20px;
            background-color: #0066cc;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .nav-buttons a:hover {
            background-color: #004a99;
        }

        .welcome-section {
            text-align: center;
            padding: 40px 20px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .welcome-section img {
            max-width: 500px;
            width: 100%;
            margin-bottom: 20px;
        }

        .welcome-section h2 {
            margin-bottom: 10px;
        }

        .welcome-section p {
            color: #555;
            font-size: 1.1em;
        }
    </style>
</head>
<body>

    <h2>👤 Bine ai venit, <?= $_SESSION['username'] ?>!</h2>

    <div class="nav-buttons">
        <a href="servicii.php">🛠️ Servicii disponibile</a>
        <a href="programare.php">📅 Programează vehicul</a>
        <a href="istoric.php">📄 Istoric lucrări</a>
        <a href="../logout.php" style="background-color: #c0392b;">🚪 Deconectare</a>
    </div>

    <div class="welcome-section">
        <img src="../assets/service_home.jpg" alt="Imagine Service Auto">
        <h2>Service Auto</h2>
        <p>La service-ul nostru, grija pentru client este prioritară. Programează-ți vehiculul rapid și consultă istoricul lucrărilor realizate!</p>
    </div>

</body>
</html>
