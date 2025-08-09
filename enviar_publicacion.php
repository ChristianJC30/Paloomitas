<?php
include __DIR__ . '/db.php';

$usuario_id = $_POST['usuario_id'];
$contenido = $_POST['contenido'];
$fecha = date("Y-m-d H:i:s");

$stmt = $pdo->prepare("INSERT INTO publicaciones (usuario_id, contenido, fecha) VALUES (?, ?, ?)");
$stmt->execute([$usuario_id, $contenido, $fecha]);
?>
