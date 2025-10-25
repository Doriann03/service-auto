<?php
require_once '../../includes/auth.php';
requireLogin();
if (!isAdmin()) {
    header("Location: ../dashboard_client.php");
    exit;
}
require_once '../../includes/db.php';

$rows = $pdo->query("SELECT * FROM IstoricAdmin ORDER BY dataOra DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>📜 Istoric Admin</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
    <p><a href="../dashboard_admin.php">⬅ Înapoi la panou</a></p>
    <h2>📜 Istoric acțiuni administrator</h2>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>ID</th>
                <th>ID Admin</th>
                <th>Nume Admin</th>
                <th>Acțiune</th>
                <th>Dată și oră</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= $row['ID'] ?></td>
                    <td><?= htmlspecialchars($row['IDAdmin']) ?></td>
                    <td><?= htmlspecialchars($row['numeAdmin']) ?></td>
                    <td><?= htmlspecialchars($row['actiune']) ?></td>
                    <td><?= $row['dataOra'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
