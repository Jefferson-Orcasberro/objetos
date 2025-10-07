<?php

require_once __DIR__ . '/Vehiculo.php';
require_once __DIR__ . '/Auto.php';
require_once __DIR__ . '/Motocicleta.php';



// >>> ¿QUÉ SON LOS OBJETOS?
// Imagina que estás construyendo una ciudad en un videojuego. Necesitas casas, autos, personas y tiendas. 
// En lugar de crear cada elemento desde cero cada vez, sería mucho más eficiente tener "moldes" o "planos" 
// que puedas usar para crear múltiples versiones del mismo tipo de cosa. 
//En programación, estos "moldes" se llaman clases, y cada "cosa" que creas usando ese molde se llama un objeto.
// Una clase es como un plano arquitectónico de una casa, y un objeto es una casa real construida usando ese plano. 
// Puedes usar el mismo plano para construir muchas casas diferentes, cada una con sus propias características específicas.


// >>> CONCEPTOS FUNDAMENTALES

// 1. CLASES:
// Una clase es como una plantilla o molde que define qué características tendrá una entidad y qué acciones podrá realizar. 
// Piensa en una clase como la ficha técnica de un auto en una fábrica, es decir, define cómo es el auto y qué puede hacer.

class Automovil {
    // Propiedades: las características que tendrá cada auto
    public $marca;
    public $modelo;
    public $color;
    public $velocidad;
    
    // Constructor: como el proceso de ensamblaje en la fábrica
    public function __construct($marca, $modelo, $color) {
        $this->marca = $marca;      // Asignamos la marca específica
        $this->modelo = $modelo;    // Asignamos el modelo específico
        $this->color = $color;      // Asignamos el color específico
        $this->velocidad = 0;       // Todos los autos empiezan detenidos
    }
    
    // Métodos: las acciones que puede realizar el auto
    public function acelerar($incremento) {
        $this->velocidad += $incremento;
        return "El auto ahora va a {$this->velocidad} km/h <br>";
    }
    
    public function frenar() {
        $this->velocidad = 0;
        return "El auto se ha detenido <br>";
    }
    
    public function describirse() {
        return "Soy un {$this->marca} {$this->modelo} de color {$this->color} <br>";
    }
}

// 2. OBJETOS:
// Un objeto es una instancia específica de una clase. 
// Es como tomar el plano del auto y crear un auto real y concreto.

// Creamos objetos específicos usando nuestra clase Auto
$miAuto = new Automovil("Toyota", "Corolla", "rojo");
$tuAuto = new Automovil("Ford", "Focus", "azul");

// Cada auto es independiente y tiene sus propias características
echo $miAuto->describirse(); // Output: "Soy un Toyota Corolla de color rojo"
echo $tuAuto->describirse(); // Output: "Soy un Ford Focus de color azul"

// Cada auto puede realizar acciones independientemente
echo $miAuto->acelerar(60); // Output: "El auto ahora va a 60 km/h"
echo $tuAuto->acelerar(80); // Output: "El auto ahora va a 80 km/h"


// ***************************************************************************************************** //
// ***************************************************************************************************** //


// OTRO EJEMPLO:
// Imaginemos una panadería. 
// El panadero tiene recetas (clases) para diferentes tipos de pan. 
// Cada receta especifica los ingredientes necesarios (propiedades) y los pasos para hacer el pan (métodos).

class Pan {
    // Propiedades: los ingredientes y características
    public String $tipoHarina;
    public int $peso;
    public String $sabor;
    public bool $estaHorneado;
    
    // Constructor: como mezclar los ingredientes iniciales
    public function __construct($tipoHarina, $peso, $sabor) {
        $this->tipoHarina = $tipoHarina;
        $this->peso = $peso;
        $this->sabor = $sabor;
        $this->estaHorneado = false; // El pan empieza crudo
    }
    
    // Métodos: los procesos de elaboración
    public function hornear($minutos) {
        if ($minutos >= 30) {
            $this->estaHorneado = true;
            return "El pan de {$this->sabor} está listo después de {$minutos} minutos <br>";
        } else {
            return "El pan necesita más tiempo en el horno <br>";
        }
    }
    
    public function obtenerInfo() {
        $estado = $this->estaHorneado ? "horneado" : "crudo";
        return "Pan de {$this->sabor} ({$this->peso}g) hecho con {$this->tipoHarina} - Estado: {$estado}";
    }
}

// Haciendo pan...

// El panadero hace diferentes panes usando la misma receta base
$panIntegral = new Pan("harina integral", 500, "integral");
$panDulce = new Pan("harina blanca", 300, "canela");

// Cada pan se hornea independientemente
echo $panIntegral->hornear(45); // Output: "El pan de integral está listo después de 45 minutos"
echo $panDulce->hornear(35);    // Output: "El pan de canela está listo después de 35 minutos"


// ***************************************************************************************************** //
// ***************************************************************************************************** //


// PROPIEDADES:
// Las propiedades son como las características físicas de un objeto real. 
// Un auto tiene color, marca y modelo; una persona tiene nombre, edad y altura. En PHP, definimos estas características dentro de la clase.
// Visibilidad de Propiedades
// PHP nos permite controlar quién puede acceder a las propiedades de un objeto, como si fuera un sistema de seguridad:

class CuentaBancaria {
    public $titular;        // Cualquiera puede ver quién es el titular
    protected $sucursal;    // Solo esta clase y sus "hijos" pueden ver la sucursal
    private $saldo;         // Solo esta clase específica puede ver el saldo
    
    public function __construct($titular, $sucursal, $saldoInicial) {
        $this->titular = $titular;
        $this->sucursal = $sucursal;
        $this->saldo = $saldoInicial;
    }
    
    // Método público para consultar el saldo
    public function consultarSaldo() {
        return "El saldo actual es: $" . number_format($this->saldo, 2) . "<br>";
    }
    
    // Método para depositar dinero
    public function depositar($cantidad) {
        if ($cantidad > 0) {
            $this->saldo += $cantidad;
            return "Depósito exitoso. " . $this->consultarSaldo();
        } else {
            return "La cantidad debe ser positiva <br>";
        }
    }
    
    // Método para retirar dinero
    public function retirar($cantidad) {
        if ($cantidad > 0 && $cantidad <= $this->saldo) {
            $this->saldo -= $cantidad;
            return "Retiro exitoso. " . $this->consultarSaldo();
        } else {
            return "Fondos insuficientes o cantidad inválida <br>";
        }
    }
}

// Ejemplo de uso
$miCuenta = new CuentaBancaria("Pepe Argento", "Sucursal Bajo Flores", 1000.00);

echo $miCuenta->titular; // Output: "Pepe Argento"
echo $miCuenta->consultarSaldo(); // Output: "El saldo actual es: $1,000.00"
echo $miCuenta->depositar(500); // Output: "Depósito exitoso. El saldo actual es: $1,500.00"
// OBS:
// echo $miCuenta->saldo; // Esto daría ERROR porque $saldo es privado


// ***************************************************************************************************** //
// ***************************************************************************************************** //


// MÉTODOS: acciones de los Objetos
// Los métodos son como las habilidades o acciones que puede realizar un objeto. 
// Un auto puede acelerar, frenar y tocar la bocina. Una calculadora puede sumar, restar y multiplicar.

// Ejemplo: Clase Calculadora
class Calculadora {
    private $historial = []; // Guardamos un registro de las operaciones
    
    // Método para sumar
    public function sumar($a, $b) {
        $resultado = $a + $b;
        $this->agregarAlHistorial("$a + $b = $resultado");
        return $resultado;
    }
    
    // Método para restar
    public function restar($a, $b) {
        $resultado = $a - $b;
        $this->agregarAlHistorial("$a - $b = $resultado");
        return $resultado;
    }
    
    // Método para multiplicar
    public function multiplicar($a, $b) {
        $resultado = $a * $b;
        $this->agregarAlHistorial("$a × $b = $resultado");
        return $resultado;
    }
    
    // Método para dividir con validación
    public function dividir($a, $b) {
        if ($b == 0) {
            return "Error: No se puede dividir por cero <br>";
        }
        $resultado = $a / $b;
        $this->agregarAlHistorial("$a ÷ $b = $resultado");
        return $resultado;
    }
    
    // Método privado para manejar el historial
    private function agregarAlHistorial($operacion) {
        $this->historial[] = date('H:i:s') . " - " . $operacion;
    }
    
    // Método para ver el historial
    public function verHistorial() {
        if (empty($this->historial)) {
            return "No hay operaciones en el historial";
        }
        
        $historialTexto = "Historial de operaciones: <br>";
        foreach ($this->historial as $operacion) {
            $historialTexto .= $operacion . "<br>";
        }
        return $historialTexto;
    }
    
    // Método para limpiar el historial
    public function limpiarHistorial() {
        $this->historial = [];
        return "Historial limpiado";
    }
}

// Usando nuestra calculadora
$calc = new Calculadora();

echo "suma: {$calc->sumar(10, 5)} <br>";       // 15
echo "resta: {$calc->multiplicar(4, 3)} <br>"; // 12
echo "división: {$calc->dividir(20, 4)} <br>";    // 5
echo $calc->dividir(10, 0);    // "Error: No se puede dividir por cero"

echo $calc->verHistorial();


// ***************************************************************************************************** //
// ***************************************************************************************************** //


// HERENCIA: Familias de Objetos
// Ejemplos de uso
$miAuto = new Auto("Honda", "Civic", "Gasolina", 4, true);
$miMoto = new Motocicleta("Yamaha", "R1", "Gasolina", 1000, "deportivo");

// Ambos pueden usar métodos heredados
echo $miAuto->acelerar(60);  // "Acelerando... Velocidad actual: 60 km/h"
echo $miMoto->acelerar(40);  // "¡Aceleración rápida en moto! Velocidad: 60 km/h"

// Cada uno tiene métodos específicos
echo $miAuto->encenderAireAcondicionado();
echo $miMoto->hacerWheelie();

// Información específica de cada tipo
echo $miAuto->obtenerInfo(); 
echo $miMoto->obtenerInfo(); 



// Para correr el servidor localmente:
// php -S localhost:8000

?>
