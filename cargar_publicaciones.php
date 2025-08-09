<?php
include __DIR__ . '/db.php';

$stmt = $pdo->query("SELECT * FROM publicaciones ORDER BY fecha DESC");

while ($pub = $stmt->fetch()) {
    echo "<div class='publicacion'>";
    echo "<p><strong>Usuario {$pub['usuario_id']}:</strong> " . htmlspecialchars($pub['contenido']) . "</p>";
    echo "<small>{$pub['fecha']}</small>";

    $pub_id = $pub['id'];

    $coment_stmt = $pdo->prepare("SELECT * FROM comentarios WHERE publicacion_id = ? ORDER BY fecha ASC");
    $coment_stmt->execute([$pub_id]);

    echo "<div class='comentarios'>";
    while ($com = $coment_stmt->fetch()) {
        echo "<div class='comentario'>";
        echo "<strong>Usuario {$com['usuario_id']}</strong>: " . htmlspecialchars($com['contenido']);
        echo " <small>{$com['fecha']}</small>";
        echo "</div>";
    }
    echo "</div>";

    echo "<form class='form-comentario'>
            <input type='hidden' name='publicacion_id' value='{$pub['id']}'>
            <input type='hidden' name='usuario_id' value='1'>
            <input type='text' name='contenido' placeholder='Escribe un comentario...' required>
            <button type='submit'>Comentar</button>
          </form>";
    echo "</div>";
}
?>
