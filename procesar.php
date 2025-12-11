<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre    = htmlspecialchars(trim($_POST['nombre'] ?? ''));
    $correo    = htmlspecialchars(trim($_POST['correo'] ?? ''));
    $mensaje   = htmlspecialchars(trim($_POST['mensaje'] ?? ''));
    $categoria = htmlspecialchars(trim($_POST['categoria'] ?? 'personas'));

    $errores = [];

    if ($nombre === '') {
        $errores[] = "El nombre es obligatorio.";
    }
    if ($correo === '') {
        $errores[] = "El correo electrónico es obligatorio.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no es válido.";
    }
    if ($mensaje === '') {
        $errores[] = "El mensaje es obligatorio.";
    }

    if (!empty($errores)) {
        echo "<h2>Error en el formulario</h2>";
        echo "<ul>";
        foreach ($errores as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
        echo "<p><a href='personas.html'>Volver al formulario</a></p>";
    } else {
        echo "<h2>¡Gracias por tu mensaje, $nombre!</h2>";
        echo "<p><strong>Categoría:</strong> " . ucfirst($categoria) . "</p>";
        echo "<p><strong>Correo:</strong> $correo</p>";
        echo "<p><strong>Mensaje:</strong> $mensaje</p>";
        echo "<p>Te responderemos pronto. ¡Felices fiestas 🎄!</p>";
        echo "<p><a href='http://localhost/TiendaNavidad/index.html'>Volver a la página</a></p>";
    }
}
?>