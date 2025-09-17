<?php
/**
 * --------------------------------------------------------------
 * Función: imprimirPiramide
 * --------------------------------------------------------------
 * Descripción:
 *   Imprime en pantalla una pirámide de asteriscos centrada.
 *
 * Parámetro:
 *   - int $altura: Número de filas de la pirámide.
 *
 * Lógica:
 *   1. Recorremos desde la fila 1 hasta la altura solicitada.
 *   2. Imprimimos primero los espacios en blanco necesarios.
 *   3. Luego imprimimos los asteriscos (2 * fila - 1).
 * --------------------------------------------------------------
 */
function imprimirPiramide(int $altura): void {
    for ($i = 1; $i <= $altura; $i++) {
        echo str_repeat(" ", $altura - $i);      // Espacios a la izquierda
        echo str_repeat("*", (2 * $i - 1));      // Asteriscos centrados
        echo "\n";
    }
}

/*
---------------------------------------------------------------
Función: imprimirPiramideInvertida
-----------------------------------------------------------
Imprimir una pirámide de asteriscos invertida (desde arriba hacia abajo).
Lógica:
Recorremos desde la fila de altura máxima hasta la fila 1.
Imprimimos espacios a la izquierda.
Luego imprimimos los asteriscos (2 * fila - 1).
---------------------------------------------------------------
 */
function imprimirPiramideInvertida(int $altura): void {
    for ($i = $altura; $i >= 1; $i--) {
        echo str_repeat(" ", $altura - $i);      // Espacios a la izquierda
        echo str_repeat("*", (2 * $i - 1));      // Asteriscos centrados
        echo "\n";
    }
}

// Se probará con una altura dada (puedes cambiar el valor)
$altura = isset($argv[1]) ? max(1, (int)$argv[1]) : 5; // Altura mínima de 1

echo "📌 Pirámide normal (altura $altura):\n"; 
imprimirPiramide($altura); // Imprimimos la pirámide normal

echo "\n📌 Pirámide invertida (altura $altura):\n"; 
imprimirPiramideInvertida($altura); // Imprimimos la pirámide invertida

echo "\n📌 Pirámide más grande (altura " . ($altura + 3) . "):\n"; 
imprimirPiramide($altura + 3);
?>
