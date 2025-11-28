<?php
class Triangle{
    private $lado1;
    private $lado2;
    private $lado3;

    public function __construct($lado1, $lado2, $lado3){
        $this->lado1 = $lado1;
        $this->lado2 = $lado2;
        $this->lado3 = $lado3;
    }

    // Perímetro
    public function getPerimetro() {
        return $this->lado1 + $this->lado2 + $this->lado3;
    }

    // Área usando fórmula de Herón
    public function getArea() {
        $s = $this->getPerimetro() / 2;
        return sqrt($s * ($s - $this->lado1) * ($s - $this->lado2) * ($s - $this->lado3));
    }
}

// Ejemplo de uso
$triangulo = new Triangle(3, 4, 5);

echo "Perímetro: " . $triangulo->getPerimetro() . "<br>";
echo "Área: " . $triangulo->getArea() . "<br>";
