
//AF 3.1:Funciones y Lógica de Programación en PHP
//Problema 1: Calculadora de descuentos

<?php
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

//Problema 2:  FizzBuzz
<?php
function FizzBuzz($numero){
    if ($numero % 3 == 0 && $numero % 5 == 0) {
        return "FizzBuzz";
    } elseif ($numero % 3 == 0) {
        return "Fizz";
    } elseif ($numero % 5 == 0) {
        return "Buzz";
    } else {
        return $numero;
    }
}

// Prueba problema 2
echo "<h3>Problema 2: FizzBuzz</h3>";
for ($i = 1; $i <= 15; $i++) {
    echo FizzBuzz($i) . "<br>";
}
echo "<br>";
?>

//Problema 3:  Validador de contraseñas
<?php
function validarContraseña($pass) {
    $tieneMayus = ($pass != strtolower($pass));
    $tieneNumero = preg_match('/[0-9]/', $pass);
    $longitud = strlen($pass);

    if ($longitud > 8 && $tieneMayus && $tieneNumero) {
        return "FUERTE";
    } elseif ($longitud > 8) {
        return "MEDIA";
    } else {
        return "DEBIL";
    }
}

// Prueba problema 3
echo "<h3>Problema 3: Validador de Contraseña</h3>";
echo "Contraseña 'Hola1234' → " . validarContraseña("Hola1234") . "<br>";
echo "Contraseña 'holacomoestas' → " . validarContraseña("holacomoestas") . "<br>";
echo "Contraseña 'hola' → " . validarContraseña("hola") . "<br><br>";

// Problema 4: Encontrar el Valor Máximo
// -----------------------------
function encontrarMaximo($array) {
    $max = $array[0];
    foreach ($array as $num) {
        if ($num > $max) {
            $max = $num;
        }
    }
    return $max;
}

// Prueba problema 4
echo "<h3>Problema 4: Encontrar el Valor Máximo</h3>";
$numeros = [3, 10, 25, 8, 19];
echo "El valor máximo es: " . encontrarMaximo($numeros) . "<br><br>";

// Problema 5: Filtrar Usuarios por Criterio
// -----------------------------
$usuarios = [
    ['nombre' => 'Ana', 'edad' => 25, 'activo' => true],
    ['nombre' => 'Juan', 'edad' => 17, 'activo' => true],
    ['nombre' => 'Pedro', 'edad' => 35, 'activo' => false],
    ['nombre' => 'Sofía', 'edad' => 22, 'activo' => true]
];

function filtrarUsuarios($lista) {
    $resultado = [];
    foreach ($lista as $usuario) {
        if ($usuario['edad'] >= 18 && $usuario['activo'] == true) {
            $resultado[] = $usuario;
        }
    }
    return $resultado;
}

// Prueba problema 5
echo "<h3>Problema 5: Filtrar Usuarios</h3>";
$filtrados = filtrarUsuarios($usuarios);
foreach ($filtrados as $u) {
    echo $u['nombre'] . " - " . $u['edad'] . " años<br>";
}

?>






