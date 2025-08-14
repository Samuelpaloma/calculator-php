<?php
require_once 'Calculadora.php';

$calc = new Calculadora();

echo "=== CALCULADORA BÁSICA ===\n";
echo "Operaciones disponibles: +, -, *, /\n";
echo "Para salir escriba 'quit'\n\n";

while (true) {
    echo "Ingrese primer número: ";
    $num1 = trim(fgets(STDIN));
    
    if ($num1 === 'quit') break;
    // Validar que el primer número sea numérico
    
    echo "Ingrese operación (+, -, *, /): ";
    $op = trim(fgets(STDIN));
    
    echo "Ingrese segundo número: ";
    $num2 = trim(fgets(STDIN));
    
    try {
        $resultado = $calc->calcular($op, floatval($num1), floatval($num2));
        echo "Resultado: $num1 $op $num2 = $resultado\n\n";
        // Después de una operación exitosa, se puede salir o continuar
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n\n";
        // Si ocurre un error, se vuelve a solicitar la operación
    }
}

echo "¡Gracias por usar la calculadora!\n";
?>