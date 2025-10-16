<?php
//AF 3.1:Funciones y Lógica de Programación en PHP
//Problema 1: Calculadora de descuentos


function calcularDescuento($precio, $categoria) {
    if ($categoria == 'electronica') {
        $descuento = 0.15;
    } elseif ($categoria == 'ropa') {
        $descuento = 0.10;
    } elseif ($categoria == 'alimentacion') {
        $descuento = 0.05;
    } else {
        $descuento = 0;
    }

    $precioFinal = $precio - ($precio * $descuento);
    return $precioFinal;
}

// Prueba problema 1
echo "<h3>Problema 1: Calculadora de Descuento</h3>";
echo "Precio final (ropa 100€): " . calcularDescuento(100, 'ropa') . "€<br>";
echo "Precio final (electronica 200€): " . calcularDescuento(200, 'electronica') . "€<br>";
echo "Precio final (alimentacion 50€): " . calcularDescuento(50, 'alimentacion') . "€<br>";
echo "Precio final (otro 80€): " . calcularDescuento(80, 'otro') . "€<br><br>";
?>


