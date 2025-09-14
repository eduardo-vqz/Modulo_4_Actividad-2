<?php


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $n = (int) $_POST["n"];
    $serie = [];

    if ($n > 0) {
        $serie[] = 0; 
    }
    if ($n > 1) {
        $serie[] = 1;
    }

    for ($i = 2; $i < $n; $i++) {
        $serie[] = $serie[$i - 1] + $serie[$i - 2];
    }

    echo "<h2>Los primeros $n términos de la serie Fibonacci son:</h2>";
    echo implode(", ", $serie);
} else {
    echo "Acceso no válido.";
}

echo '<br><br><a href="../index.html">⬅ Volver al Menú</a>';

?>
