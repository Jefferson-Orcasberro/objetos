<?php

// Clase hija: Auto (hereda de Vehículo + características específicas)
class Auto extends Vehiculo {
    private $numeroPuertas;
    private $tieneAireAcondicionado;
    
    public function __construct($marca, $modelo, $combustible, $numeroPuertas, $tieneAire) {
        // Llamamos al constructor del padre
        parent::__construct($marca, $modelo, $combustible);
        
        // Agregamos características específicas del auto
        $this->numeroPuertas = $numeroPuertas;
        $this->tieneAireAcondicionado = $tieneAire;
    }
    
    // Método específico de los autos
    public function encenderAireAcondicionado() {
        if ($this->tieneAireAcondicionado) {
            return "Aire acondicionado encendido - ambiente fresco <br>";
        } else {
            return "Este auto no tiene aire acondicionado <br>";
        }
    }
    
    // Sobrescribimos el método del padre para agregar información específica
    public function obtenerInfo() {
        $infoBase = parent::obtenerInfo(); // Obtenemos la info del padre
        $aire = $this->tieneAireAcondicionado ? "Sí" : "No";
        return $infoBase . " - Puertas: {$this->numeroPuertas} - A/C: {$aire} <br>";
    }
}

?>
