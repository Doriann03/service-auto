<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: dashboard_client.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Înregistrare Client</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <h2>📝 Înregistrare Client</h2>
    <?php if (isset($_GET['error'])): ?>
        <p style="color:red"><?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>
    <?php if (isset($_GET['success'])): ?>
        <p style="color:green">✅ Cont creat cu succes! <a href="login.php">Autentifică-te</a></p>
    <?php endif; ?>

    <form action="../controllers/registerController.php" method="post">
        <label>Nume:<br>
            <input type="text" name="nume" required>
        </label><br><br>

        <label>Prenume:<br>
            <input type="text" name="prenume" required>
        </label><br><br>

        <label>Telefon:<br>
            <input type="text" name="telefon">
        </label><br><br>

        <label>Email:<br>
            <input type="email" name="email">
        </label><br><br>

        <label>Username:<br>
            <input type="text" name="username" required>
        </label><br><br>

        <label>Parolă:<br>
            <input type="password" name="password" required>
        </label><br><br>

        <button type="submit">Creează cont</button>
    </form>
</body>
</html>
