<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $texto = $_POST["texto"];

       $invertido = strrev($texto);

    if ($texto === $invertido) {
        echo "<h2>La cadena \"" . htmlspecialchars($texto) . "\" es un palíndromo.</h2>";
    } else {
        echo "<h2>La cadena \"" . htmlspecialchars($texto) . "\" NO es un palíndromo.</h2>";
    }
} else {
    echo "Acceso no válido.";
}
echo '<br><br><a href="../index.html">⬅ Volver al Menú</a>';
?>
