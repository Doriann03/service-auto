<?php
require_once '../includes/db.php';
require_once '../includes/log_utils.php';

$nume = trim($_POST['nume'] ?? '');
$prenume = trim($_POST['prenume'] ?? '');
$telefon = trim($_POST['telefon'] ?? '');
$email = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validare simplă
if (!$nume || !$prenume || !$username || !$password) {
    header("Location: ../views/register.php?error=Toate câmpurile obligatorii trebuie completate!");
    exit;
}

// Verificăm dacă username-ul este deja luat
$check = $pdo->prepare("SELECT COUNT(*) FROM Client WHERE username = ?");
$check->execute([$username]);
if ($check->fetchColumn() > 0) {
    header("Location: ../views/register.php?error=Acest username este deja folosit.");
    exit;
}

// Hash parola
$hash = sha1($password);

// Inserăm în baza de date cu tipUtilizator implicit "Client"
$stmt = $pdo->prepare("
    INSERT INTO Client (nume, prenume, telefon, email, username, password, tipUtilizator)
    VALUES (?, ?, ?, ?, ?, ?, 'Client')
");
$stmt->execute([$nume, $prenume, $telefon, $email, $username, $hash]);
$idc = $pdo->lastInsertId();
logClientAction($idc, "$nume $prenume", "Înregistrare cont nou");


header("Location: ../views/register.php?success=1");
exit;
