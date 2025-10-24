<?php

echo "=== EJERCICIOS DE PATRONES DE DISEÑO EN PHP ===\n\n";

// ============================================
// EJERCICIO 1: PATRON FACTORY
// ============================================

echo "--- EJERCICIO 1: PATRON FACTORY ---\n";

// Interface para los personajes
interface Personaje {
    public function atacar(): string;
    public function getVelocidad(): int;
    public function getNombre(): string;
}

// Clase Esqueleto
class Esqueleto implements Personaje {
    public function atacar(): string {
        return "El esqueleto lanza huesos filosos";
    }
    
    public function getVelocidad(): int {
        return 8;
    }
    
    public function getNombre(): string {
        return "Esqueleto";
    }
}

// Clase Zombi
class Zombi implements Personaje {
    public function atacar(): string {
        return "El zombi tira la dentadura de la muerte";
    }
    
    public function getVelocidad(): int {
        return 3;
    }
    
    public function getNombre(): string {
        return "Zombi";
    }
}

// Factory para crear personajes
class PersonajeFactory {
    public static function crearPersonaje(string $nivel): Personaje {
        switch(strtolower($nivel)) {
            case 'facil':
                return new Esqueleto();
            case 'dificil':
                return new Zombi();
            default:
                throw new Exception("Nivel no válido");
        }
    }
}

// Uso del Factory
$personajeFacil = PersonajeFactory::crearPersonaje('facil');
echo "Nivel Facil - Personaje: {$personajeFacil->getNombre()}\n";
echo "  Ataque: {$personajeFacil->atacar()}\n";
echo "  Velocidad: {$personajeFacil->getVelocidad()}\n\n";

$personajeDificil = PersonajeFactory::crearPersonaje('dificil');
echo "Nivel Difícil - Personaje: {$personajeDificil->getNombre()}\n";
echo "  Ataque: {$personajeDificil->atacar()}\n";
echo "  Velocidad: {$personajeDificil->getVelocidad()}\n\n";

// ============================================
// EJERCICIO 2: PATRON ADAPTER
// ============================================

echo "--- EJERCICIO 2: PATRON ADAPTER ---\n";

// Interfaz de archivos Windows 10
interface ArchivoWindows10 {
    public function abrirEnWindows10(): string;
}

// Clases de archivos Windows 7
class WordWindows7 {
    public function abrirWord7(): string {
        return "Abriendo documento Word en formato Windows 7";
    }
}

class ExcelWindows7 {
    public function abrirExcel7(): string {
        return "Abriendo hoja de cálculo Excel en formato Windows 7";
    }
}

class PowerPointWindows7 {
    public function abrirPowerPoint7(): string {
        return "Abriendo presentación PowerPoint en formato Windows 7";
    }
}

// Adapters para cada tipo de archivo
class WordAdapter implements ArchivoWindows10 {
    private $wordWin7;
    
    public function __construct(WordWindows7 $wordWin7) {
        $this->wordWin7 = $wordWin7;
    }
    
    public function abrirEnWindows10(): string {
        return "[ADAPTER] Convirtiendo... " . $this->wordWin7->abrirWord7() . " -> Compatible con Windows 10";
    }
}

class ExcelAdapter implements ArchivoWindows10 {
    private $excelWin7;
    
    public function __construct(ExcelWindows7 $excelWin7) {
        $this->excelWin7 = $excelWin7;
    }
    
    public function abrirEnWindows10(): string {
        return "[ADAPTER] Convirtiendo... " . $this->excelWin7->abrirExcel7() . " -> Compatible con Windows 10";
    }
}

class PowerPointAdapter implements ArchivoWindows10 {
    private $pptWin7;
    
    public function __construct(PowerPointWindows7 $pptWin7) {
        $this->pptWin7 = $pptWin7;
    }
    
    public function abrirEnWindows10(): string {
        return "[ADAPTER] Convirtiendo... " . $this->pptWin7->abrirPowerPoint7() . " -> Compatible con Windows 10";
    }
}

// Uso del Adapter
$wordWin7 = new WordWindows7();
$wordAdapter = new WordAdapter($wordWin7);
echo $wordAdapter->abrirEnWindows10() . "\n";

$excelWin7 = new ExcelWindows7();
$excelAdapter = new ExcelAdapter($excelWin7);
echo $excelAdapter->abrirEnWindows10() . "\n";

$pptWin7 = new PowerPointWindows7();
$pptAdapter = new PowerPointAdapter($pptWin7);
echo $pptAdapter->abrirEnWindows10() . "\n\n";

// ============================================
// EJERCICIO 3: PATRON DECORATOR
// ============================================

echo "--- EJERCICIO 3: PATRÓN DECORATOR ---\n";

// Interfaz base para personajes
interface PersonajeVideojuego {
    public function getDescripcion(): string;
    public function getPoder(): int;
}

// Personajes concretos
class Guerrero implements PersonajeVideojuego {
    public function getDescripcion(): string {
        return "Guerrero";
    }
    
    public function getPoder(): int {
        return 50;
    }
}

class Mago implements PersonajeVideojuego {
    public function getDescripcion(): string {
        return "Mago";
    }
    
    public function getPoder(): int {
        return 40;
    }
}

// Decorator base
abstract class ArmaDecorator implements PersonajeVideojuego {
    protected $personaje;
    
    public function __construct(PersonajeVideojuego $personaje) {
        $this->personaje = $personaje;
    }
    
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion();
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder();
    }
}

// Decoradores concretos (Armas)
class Espada extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " + Espada";
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder() + 30;
    }
}

class Arco extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " + Arco";
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder() + 25;
    }
}

class BastonMagico extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " + Bastón Mágico";
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder() + 35;
    }
}

class Escudo extends ArmaDecorator {
    public function getDescripcion(): string {
        return $this->personaje->getDescripcion() . " + Escudo";
    }
    
    public function getPoder(): int {
        return $this->personaje->getPoder() + 15;
    }
}

// Uso del Decorator
$guerrero = new Guerrero();
echo "Personaje: {$guerrero->getDescripcion()}, Poder: {$guerrero->getPoder()}\n";

$guerreroConEspada = new Espada($guerrero);
echo "Personaje: {$guerreroConEspada->getDescripcion()}, Poder: {$guerreroConEspada->getPoder()}\n";

$guerreroCompleto = new Escudo(new Espada($guerrero));
echo "Personaje: {$guerreroCompleto->getDescripcion()}, Poder: {$guerreroCompleto->getPoder()}\n\n";

$mago = new Mago();
echo "Personaje: {$mago->getDescripcion()}, Poder: {$mago->getPoder()}\n";

$magoConBaston = new BastonMagico($mago);
echo "Personaje: {$magoConBaston->getDescripcion()}, Poder: {$magoConBaston->getPoder()}\n";

$magoPoderoso = new Arco(new BastonMagico($mago));
echo "Personaje: {$magoPoderoso->getDescripcion()}, Poder: {$magoPoderoso->getPoder()}\n\n";

// ============================================
// EJERCICIO 4: PATRON STRATEGY
// ============================================

echo "--- EJERCICIO 4: PATRON STRATEGY ---\n";

// Interfaz Strategy
interface EstrategiaSalida {
    public function mostrar(string $mensaje): void;
}

// Estrategias concretas
class SalidaConsola implements EstrategiaSalida {
    public function mostrar(string $mensaje): void {
        echo "[CONSOLA] $mensaje\n";
    }
}

class SalidaJSON implements EstrategiaSalida {
    public function mostrar(string $mensaje): void {
        $json = json_encode([
            'tipo' => 'mensaje',
            'contenido' => $mensaje,
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_PRETTY_PRINT);
        echo "[JSON]\n$json\n";
    }
}

class SalidaTXT implements EstrategiaSalida {
    private $nombreArchivo = 'salida.txt';
    
    public function mostrar(string $mensaje): void {
        $contenido = "[" . date('Y-m-d H:i:s') . "] $mensaje\n";
        file_put_contents($this->nombreArchivo, $contenido, FILE_APPEND);
        echo "[TXT] Mensaje guardado en archivo: {$this->nombreArchivo}\n";
    }
}

// Contexto que usa las estrategias
class SistemaMensajes {
    private $estrategia;
    
    public function setEstrategia(EstrategiaSalida $estrategia): void {
        $this->estrategia = $estrategia;
    }
    
    public function mostrarMensaje(string $mensaje): void {
        if ($this->estrategia === null) {
            throw new Exception("No se ha definido una estrategia de salida");
        }
        $this->estrategia->mostrar($mensaje);
    }
}

// Uso del Strategy
$sistema = new SistemaMensajes();
$mensaje = "Hola, este es un mensaje de prueba";

// Salida por consola
$sistema->setEstrategia(new SalidaConsola());
$sistema->mostrarMensaje($mensaje);
echo "\n";

// Salida en formato JSON
$sistema->setEstrategia(new SalidaJSON());
$sistema->mostrarMensaje($mensaje);
echo "\n";

// Salida a archivo TXT
$sistema->setEstrategia(new SalidaTXT());
$sistema->mostrarMensaje($mensaje);


?>