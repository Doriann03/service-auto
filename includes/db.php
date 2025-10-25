<?php
// Setări conexiune
$host = 'PAW';
$db   = 'dn198';
$user = 'dn198';
$pass = '25q7mhof';
$charset = 'utf8mb4';

// DSN = Data Source Name
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opțiuni pentru PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Aruncă excepții la erori
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Returnează datele ca array asociativ
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Folosește prepare nativ din MySQL
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Afișare eroare personalizată + logare dacă vrei
    echo "Eroare la conectarea la baza de date: " . $e->getMessage();
    exit;
}
?>
