<?php
// Datos guardados
$usuarioGuardado = "admin";
$contrasenaGuardada = "1234";

// Datos ingresados (puedes cambiarlos para probar)
$usuarioIngresado = "admin";
$contrasenaIngresada = "1234";

// Verificar acceso
if ($usuarioIngresado == $usuarioGuardado && $contrasenaIngresada == $contrasenaGuardada) {
    echo "Acceso concedido.";
} else {
    echo "Acceso denegado.";
}
?>