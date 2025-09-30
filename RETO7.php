<!DOCTYPE html> 
<!-- Declara que el documento es HTML5; ayuda al navegador a renderizar correctamente -->
<html lang="es"> <!-- El contenido principal está en español; mejora accesibilidad y SEO -->
<head> <!-- Cabecera del documento: metadatos y recursos no visibles directamente -->
    <meta charset="UTF-8"> <!-- Conjunto de caracteres UTF-8 permite tildes, ñ, símbolos -->
    <title>Calculadora Básica en PHP</title> <!-- Título que se muestra en la pestaña del navegador -->
</head>
<body>
<!-- Comienza el contenido visible de la página -->
<h2>Calculadora Básica</h2> <!-- Encabezado para el usuario -->

<!-- FORMULARIO: captura de datos del usuario -->
<!-- action (omitido) => por defecto envía a esta misma URL; method="post" => manda datos en el cuerpo de la petición -->
<form method="post"> <!-- Inicio formulario; POST evita mostrar datos en la URL y permite más volumen -->

    <!-- Número 1 -->
    <label for="a">Número 1:</label>
    <input type="number" step="any" name="a" id="a" required>
    <br><br>

    <!-- Número 2 -->
    <label for="b">Número 2:</label>
    <input type="number" step="any" name="b" id="b" required>
    <br><br>

    <!-- Operación -->
    <label for="operacion">Operación:</label>
    <select name="operacion" id="operacion" required>
        <option value="suma">Suma (+)</option>
        <option value="resta">Resta (-)</option>
        <option value="multiplicacion">Multiplicación (×)</option>
        <option value="division">División (÷)</option>
    </select>
    <br><br>

    <!-- Botón para enviar -->
    <input type="submit" value="Calcular">
</form>

<hr> <!-- Regla horizontal; separación visual entre formulario y resultado -->

<?php 
/* A partir de aquí corre PHP: lógica del lado servidor */

// Definimos función para calcular
function calcular($a, $b, $operacion) {
    switch($operacion) {
        case "suma":
            return $a + $b;
        case "resta":
            return $a - $b;
        case "multiplicacion":
            return $a * $b;
        case "division":
            if ($b != 0) {
                return $a / $b;
            } else {
                return "Error: división por cero";
            }
        default: // Si $operacion tiene un valor no previsto
            return "Operación no válida"; // Mensaje de error por buena práctica
    }
}

/* PROCESAMIENTO DEL FORMULARIO: solo se ejecuta si el usuario acaba de enviar (POST) */
if ($_SERVER["REQUEST_METHOD"] === "POST") { // método HTTP usado; uso === (comparación estricta)
    // $_POST es un array superglobal con los datos del formulario (clave = name del input)

    // Convertimos a float para asegurar tipo numérico
    $a = isset($_POST["a"]) ? (float) $_POST["a"] : 0.0;
    $b = isset($_POST["b"]) ? (float) $_POST["b"] : 0.0;
    $operacion = isset($_POST["operacion"]) ? $_POST["operacion"] : "";

    // Llamada a la función con los datos capturados
    $resultado = calcular($a, $b, $operacion); // Puede ser número o texto de error

    // Imprime HTML de resultado
    echo "<h3>Resultado: " . htmlspecialchars((string)$resultado, ENT_QUOTES, "UTF-8") . "</h3>";
}
?>

</body>
</html>