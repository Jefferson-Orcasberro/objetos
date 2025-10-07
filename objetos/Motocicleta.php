<?php

// Clase hija: Motocicleta (hereda de Vehículo + características específicas)
class Motocicleta extends Vehiculo {
    private $cilindrada;
    private $tipoManillar;
    
    public function __construct($marca, $modelo, $combustible, $cilindrada, $tipoManillar) {
        parent::__construct($marca, $modelo, $combustible);
        $this->cilindrada = $cilindrada;
        $this->tipoManillar = $tipoManillar;
    }
    
    // Método específico de las motocicletas
    public function hacerWheelie() {
        if ($this->velocidad > 50) {
            return "¡Haciendo wheelie! (Velocidad: {$this->velocidad} km/h) <br>";
        } else {
            return "Necesitas más velocidad para hacer un wheelie <br>";
        }
    }
    
    // Sobrescribimos acelerar porque las motos aceleran diferente
    public function acelerar($incremento) {
        // Las motos aceleran más rápido
        $incremento = $incremento * 1.5;
        $this->velocidad += $incremento;
        return "¡Aceleración rápida en moto! Velocidad: {$this->velocidad} km/h <br>";
    }
    
    public function obtenerInfo() {
        $infoBase = parent::obtenerInfo();
        return $infoBase . " - Cilindrada: {$this->cilindrada}cc - Manillar: {$this->tipoManillar}";
    }
}

?>
