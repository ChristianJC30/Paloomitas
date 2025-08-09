<?php
$host = 'localhost';
$db = 'palom';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // No mostrar mensaje de conexión estable en producción
    // echo("conexion estable");
} catch (PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}
?>
