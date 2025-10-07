<?php

// HERENCIA: para familias de Objetos
// La herencia es como una familia. Los hijos heredan características de sus padres, pero también pueden tener sus propias características únicas. 
// En PHP, una clase puede heredar propiedades y métodos de otra clase.

// Ejemplo: Familia de Vehículos

// Clase padre: Vehículo (características generales)
class Vehiculo {
    protected $marca;
    protected $modelo;
    protected $combustible;
    protected $velocidad;
    
    public function __construct($marca, $modelo, $combustible) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->combustible = $combustible;
        $this->velocidad = 0;
    }
    
    // Métodos que todos los vehículos pueden usar
    public function acelerar($incremento) {
        $this->velocidad += $incremento;
        return "Acelerando... Velocidad actual: {$this->velocidad} km/h <br>";
    }
    
    public function frenar() {
        $this->velocidad = 0;
        return "Vehículo detenido <br>";
    }
    
    public function obtenerInfo() {
        return "{$this->marca} {$this->modelo} - Combustible: {$this->combustible} <br>";
    }
}

?>
