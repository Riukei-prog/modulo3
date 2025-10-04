<?php
// Precio original de la compra
$precioOriginal = 120;

// Inicializar descuento
$descuento = 0;

// Aplicar reglas de descuento
if ($precioOriginal > 100) {
    $descuento = 0.15;
} elseif ($precioOriginal >= 50) {
    $descuento = 0.05;
} else {
    $descuento = 0;
}

// Calcular monto descontado y precio final
$montoDescuento = $precioOriginal * $descuento;
$precioFinal = $precioOriginal - $montoDescuento;

// Mostrar resultados
echo "Precio original: $" . $precioOriginal . "<br>";
echo "Descuento aplicado: $" . $montoDescuento . "<br>";
echo "Precio final: $" . $precioFinal;
?>