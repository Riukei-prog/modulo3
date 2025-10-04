<?php
// Número del día (puedes cambiarlo para probar)
$numeroDia = 3;

// Convertir número a día de la semana
switch ($numeroDia) {
    case 1:
        echo "📅 Lunes";
        break;
    case 2:
        echo "📅 Martes";
        break;
    case 3:
        echo "📅 Miércoles";
        break;
    case 4:
        echo "📅 Jueves";
        break;
    case 5:
        echo "📅 Viernes";
        break;
    case 6:
        echo "📅 Sábado";
        break;
    case 7:
        echo "📅 Domingo";
        break;
    default:
        echo "⚠️ Número inválido. Debe estar entre 1 y 7.";
}
?>