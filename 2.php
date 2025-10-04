<?php
/ Definir la constante del tipo de cambio
define("CAMBIO_EURO", 0.92);

// Cantidad en dólares
$dolares = 100;

// Conversión a euros
$euros = $dolares * CAMBIO_EURO;

// Mostrar el resultado
echo " $" . $dolares . " dólares equivalen a  €" . $euros . " euros.";
?>