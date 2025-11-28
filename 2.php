<?php
class Average {
    private $numero1;
    private $numero2;
    private $numero3;

    public function __construct($numero1, $numero2, $numero3){
        $this->numero1 = $numero1;
        $this->numero2 = $numero2;
        $this->numero3 = $numero3;
    }

    public function calcularPromedio(){
        $promedio = ($this->numero1 + $this->numero2 + $this->numero3) / 3;
        echo "Promedio: " . $promedio . "<br>";
    }
}

$prom = new Average(5, 7, 9);
$prom->calcularPromedio();