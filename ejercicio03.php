<?php
/*
--------------------------------------------------------------------
Función: frecuenciaCaracteres
--------------------------------------------------------------------------
Calcular la frecuencia de cada carácter en una cadena de texto.
Lógica:
Convertimos la cadena en un array de caracteres (soporte UTF-8).
Recorremos cada carácter e incrementamos su contador en el array $frecuencia.
Devolvemos el array asociativo resultante.
-----------------------------------------------------------------------------
 */
function frecuenciaCaracteres(string $texto): array {
    // Soporte para multibyte (tildes, eñes, etc.)
    mb_internal_encoding('UTF-8');

    // Convertimos la cadena en un array de caracteres
    $caracteres = preg_split('//u', $texto, -1, PREG_SPLIT_NO_EMPTY);

    $frecuencia = [];
    foreach ($caracteres as $c) {
        // Si ya existe el carácter en el array, incrementamos, si no, lo inicializamos en 1
        $frecuencia[$c] = ($frecuencia[$c] ?? 0) + 1;
    }

    return $frecuencia;
}

// Momento de probarlo
$texto = "Hola mundo PHP"; // Puedes cambiar esta cadena para probar
echo "📜 Texto analizado: \"$texto\"\n\n"; 
$frecuencias = frecuenciaCaracteres($texto); // Se obtiene la frecuencia de caracteres
echo "🔢 Frecuencia de caracteres:\n";
foreach ($frecuencias as $caracter => $cantidad) { // Recorremos el array para mostrar
    echo ($caracter === ' ' ? "[espacio]" : "'$caracter'") . " => $cantidad\n"; // Mostramos cada carácter y su frecuencia
}

// Ordenamos el array por frecuencia de mayor a menor
arsort($frecuencias);

echo "\n📊 Caracteres ordenados por frecuencia (mayor a menor):\n"; 
foreach ($frecuencias as $caracter => $cantidad) { // Recorremos el array ordenado
    echo ($caracter === ' ' ? "[espacio]" : "'$caracter'") . " => $cantidad\n"; // Mostramos cada carácter y su frecuencia
}
?>
