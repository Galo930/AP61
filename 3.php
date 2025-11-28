<?php
class Empleado {
    private $nombre;
    private $salarioHora;
    private $horasDia;

   
    public function __construct($nombre, $salarioHora, $horasDia){
        $this->nombre = $nombre;
        $this->salarioHora = $salarioHora;
        $this->horasDia = $horasDia;
    }

   
    public function getSalarioMensual(){
        return $this->salarioHora * $this->horasDia * 30; 
    }

  
    public function AddSal(){
        if($this->getSalarioMensual() < 500){
            $this->salarioHora += 10;
        }
    }

    
    public function AddWork(){
        if($this->horasDia > 6){
            $this->salarioHora += 5;
        }
    }

    public function mostrarSalarioFinal(){
        $this->AddSal();
        $this->AddWork();
        $salarioFinal = $this->getSalarioMensual();
        echo "Empleado: {$this->nombre}<br>";
        echo "Salario final mensual: {$salarioFinal} €<br>";
    }
}
$empleado1 = new Empleado("Juan", 15, 7);
$empleado1->mostrarSalarioFinal();