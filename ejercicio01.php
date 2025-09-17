<?php
/*
---------------------------------------------------------------------------------
Función: listaInvertida
---------------------------------------------------------------------------------
Recibe un array de números y devuelve uno nuevo con los 
mismos elementos en orden inverso.
------------------------------------------------------------------------------------
 */
function listaInvertida(array $lista): array { // array $lista es el parámetro de entrada
    // array_reverse es eficiente y mantiene el orden invertido
    return array_reverse($lista); // Retornamos el array invertido
}
/*
Definimos un array de números, luego llamamos a listaInvertida() para invertirlos
y por ultimo mostramos el array original e invertido.
 */
$numeros = [10, 20, 30, 40, 50, 60, 70];
$numerosInvertidos = listaInvertida($numeros);

// Mostrar array original
echo "📋 Lista original: [" . implode(", ", $numeros) . "]" . PHP_EOL;

// Mostrar array invertido
echo "🔄 Lista invertida: [" . implode(", ", $numerosInvertidos) . "]" . PHP_EOL;
?>
