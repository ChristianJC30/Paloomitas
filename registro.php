<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    // Verificar si el nombre de usuario ya existe
    $check = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE nombre_usuario = ?");
    $check->execute([$usuario]);
    $existe = $check->fetchColumn();

    if ($existe > 0) {
        echo "El usuario ya existe.";
        exit;
    }

    // Encriptar la contraseña y registrar al usuario
    $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre_usuario, contrasena) VALUES (?, ?)");
    if ($stmt->execute([$usuario, $contrasena_hash])) {
        header("Location: ../index.html");
        exit;
    } else {
        echo "Error al registrar el usuario.";
    }
}
?>
