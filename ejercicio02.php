<?php
/*
-------------------------------------------------------------------------
Función: sumaPares
----------------------------------------------------------------------------
Calcula la suma de todos los números pares dentro de un array.
Lógica:
Recorremos la lista con un foreach.
Verificamos si cada número es par usando módulo (%).
Si es par, lo acumulamos en $suma.
--------------------------------------------------------------
 */
function sumaPares(array $listaNumeros): int {
    $suma = 0;
    foreach ($listaNumeros as $numero) {
        if ($numero % 2 === 0) { // Verificamos si es par
            $suma += $numero;   // Acumulamos el valor en la suma
        }
    }
    return $suma;
}

// Momento de probarlo
$numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 12, 15, 18]; // Puedes cambiar esta lista para probar
echo "📋 Lista de números: [" . implode(", ", $numeros) . "]" . PHP_EOL;
$numerosPares = array_values(array_filter($numeros, fn($n) => $n % 2 === 0)); // Filtramos solo los pares
echo "✅ Números pares encontrados: [" . implode(", ", $numerosPares) . "]" . PHP_EOL; // Mostrar solo los pares


echo "➕ Suma de números pares: " . sumaPares($numeros) . PHP_EOL;
?>
