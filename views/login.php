<?php
session_start();
if (isset($_SESSION['user'])) {
    // Redirecționează în funcție de rol
    if ($_SESSION['user']['tipUtilizator'] === 'Admin') {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: dashboard_client.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Autentificare - Service Auto</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <h2>Autentificare</h2>
    <?php if (isset($_GET['error'])): ?>
        <p style="color:red"><?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>
    <form action="../controllers/loginController.php" method="post">
        <label>Username:<br>
            <input type="text" name="username" required>
        </label><br><br>

        <label>Parolă:<br>
            <input type="password" name="password" required>
        </label><br><br>

        <button type="submit">Autentificare</button>
    </form>

    <!-- ✅ Buton de înregistrare -->
    <p style="margin-top: 20px;">
        Nu ai cont? <a href="register.php">Înregistrează-te aici</a>
    </p>
</body>
</html>
