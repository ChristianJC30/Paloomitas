<?php
include __DIR__ . '/db.php';

$usuario_id = $_POST['usuario_id'];
$publicacion_id = $_POST['publicacion_id'];
$contenido = $_POST['contenido'];
$fecha = date("Y-m-d H:i:s");

$stmt = $pdo->prepare("INSERT INTO comentarios (publicacion_id, usuario_id, contenido, fecha) VALUES (?, ?, ?, ?)");
$stmt->execute([$publicacion_id, $usuario_id, $contenido, $fecha]);
?>
