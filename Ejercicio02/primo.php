<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $num = (int) $_POST["num"];
    $esPrimo = true;

    if ($num <= 1) {
        $esPrimo = false;
    } else {
        for ($i = 2; $i <= sqrt($num); $i++) {
            if ($num % $i == 0) {
                $esPrimo = false;
                break;
            }
        }
    }

    if ($esPrimo) {
        echo "<h2>El número $num es primo.</h2>";
    } else {
        echo "<h2>El número $num NO es primo.</h2>";
    }
} else {
    echo "Acceso no válido.";
}
echo '<br><br><a href="../index.html">⬅ Volver al Menú</a>';
?>
