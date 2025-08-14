<?php
class Calculadora {
    
    public function sumar($a, $b) {
        return $a + $b;
    }
    
    public function restar($a, $b) {
        return $a - $b;
    }
    
    public function multiplicar($a, $b) {
        return $a * $b;
    }
    
    public function dividir($a, $b) {
        if ($b == 0) {
            throw new InvalidArgumentException("No se puede dividir entre cero");
        }
        return $a / $b;
    }
    
    public function calcular($operacion, $a, $b) {
        switch($operacion) {
            case '+':
                return $this->sumar($a, $b);
            case '-':
                return $this->restar($a, $b);
            case '*':
                return $this->multiplicar($a, $b);
            case '/':
                return $this->dividir($a, $b);
            default:
                throw new InvalidArgumentException("Operación no válida");
                
        }
    }
}
?>