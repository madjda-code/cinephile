<?php

// Fichier de base pour le relier avec la basse de données sql 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// identifiant de la basse de donnée sur wampserveur 
$dbHost = 'localhost';
$dbName = 'cinephile';
$dbUser = 'root';
$dbPass = '';

// Connexion PDO en UTF-8 (accents et caractères spéciaux)
try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

} catch (PDOException $e) {
    // Arrête le script et affiche l'erreur 
    die('Erreur de connexion à la base de données : ' . htmlspecialchars($e->getMessage()));
}
?>
