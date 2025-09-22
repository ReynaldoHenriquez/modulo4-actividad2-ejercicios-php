<?php

//EJERCICIO 1
function generarFibonacci($n) {
    $a = 0;
    $b = 1;
    $contador = 0;

    while ($contador < $n) {

        if ($contador == 0) {
            echo $a . " ";
        } else if ($contador == 1) {
            echo $b . " ";
        } else {
            $siguiente = $a + $b;
            echo $siguiente . " ";
            $a = $b;
            $b = $siguiente;
        }

        $contador++;
    }
}

// EJERCICIO 2
function esPrimo($numero) {
    if ($numero <= 1) {
        return false;
    }

    if ($numero == 2) {
        return true;
    }

    if ($numero % 2 == 0) {
        return false;
    }

    $i = 3;
    while ($i * $i <= $numero) {
        if ($numero % $i == 0) {
            return false;
        }
        $i = $i + 2;
    }

    return true;
}


//EJERCICIO 3
function esPalindromo($cadena) {
    $cadenaLimpia = strtolower(str_replace(' ', '', $cadena));
    $cadenaInvertida = strrev($cadenaLimpia);

    if ($cadenaLimpia == $cadenaInvertida) {
        return true;
    } else {
        return false;
    }
}


// PRUEBA

echo "<h2>1. Prueba de la Serie Fibonacci</h2>";
$terminos = 10;
echo "Generando los primeros " . $terminos . " terminos: ";
generarFibonacci($terminos);
echo "<br>";

echo "<h2>2. Prueba de Numeros Primos</h2>";
$num1 = 17;
$num2 = 15;
$num3 = 2;

echo "El numero " . $num1 . " es primo: ";
if (esPrimo($num1)) {
    echo "Sí, es primo.";
} else {
    echo "No, no es primo.";
}
echo "<br>";

echo "El numero " . $num2 . " es primo: ";
if (esPrimo($num2)) {
    echo "Si, es primo.";
} else {
    echo "No, no es primo.";
}
echo "<br>";

echo "El numero " . $num3 . " es primo: ";
if (esPrimo($num3)) {
    echo "Si, es primo.";
} else {
    echo "No, no es primo.";
}

echo "<h2>3. Prueba de Palindromos</h2>";
$palabra1 = "reconocer";
$palabra2 = "computadora";
$frase3 = "Anita lava la tina";

echo "La palabra '" . $palabra1 . "' es palindromo: ";
if (esPalindromo($palabra1)) {
    echo "Si.";
} else {
    echo "No.";
}
echo "<br>";

echo "La palabra '" . $palabra2 . "' es palindromo: ";
if (esPalindromo($palabra2)) {
    echo "Si.";
} else {
    echo "No.";
}
echo "<br>";

echo "La frase '" . $frase3 . "' es palindromo: ";
if (esPalindromo($frase3)) {
    echo "Si.";
} else {
    echo "No.";
}

?>