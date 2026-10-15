<?php
try {
    $host = 'localhost';
    $dbname = 'Sabanix';
    $username = 'root';
    $password = '';

    $this->con = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,     // OBLIGATOIRE
        $password,     // OBLIGATOIRE
        [              // OPTIONS
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ]
    );

} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}
?>
