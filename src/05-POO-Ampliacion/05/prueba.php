
<?php

require_once "Registro.php";


// 1. Crear un registro mediante __callStatic()
$r = Registro::crear();

// 2. Asignar propiedades mediante __set()
$r->tema = "oscuro";
$r->idioma = "  Español";



echo "Tema guardado: " . $r->tema . "<br>";
echo "Idioma guardado: " . $r->idioma . "<br>";

// 3. Comprobar existencia mediante __isset()


echo "¿Existe tema? ";
var_dump(isset($r->tema));

echo "<br>¿Existe idioma? ";
var_dump(isset($r->idioma));

// 4. Obtener mediante __call()


echo "Tema obtenido: " . $r->obtener("tema") . "<br>";

// 5. Invocar el objeto mediante __invoke()


echo "Tema invocado: " . $r("tema") . "<br>";

// 6. Convertir a texto mediante __toString()


echo $r . "<br>";

// 7. Depurar mediante __debugInfo()


var_dump($r);

// 8. Eliminar propiedad mediante __unset()


unset($r->idioma);

echo "¿Existe idioma después de borrar? ";
var_dump(isset($r->idioma));

echo "<br>Lectura de idioma después de borrar: ";
var_dump($r->idioma);

// 9. Leer una propiedad inexistente mediante __get()


var_dump($r->autor);

// 10. Capturar tres errores controlados


// Propiedad no permitida
try {
    $r->color = "rosa";
} catch (InvalidArgumentException $e) {
    echo "Error 1: " . $e->getMessage() . "<br>";
}

// Método no permitido
try {
    $r->eliminar();
} catch (BadMethodCallException $e) {
    echo "Error 2: " . $e->getMessage() . "<br>";
}

// Método estático no permitido
try {
    Registro::modificar();
} catch (BadMethodCallException $e) {
    echo "Error 3: " . $e->getMessage() . "<br>";
}

// 11. Exportar y reconstruir el registro


$contenido = "<?php\nreturn " . var_export($r, true) . ";\n";

file_put_contents("registro_exportado.php", $contenido);

$reconstruido = require "registro_exportado.php";

echo "Tema del registro reconstruido: ";
echo $reconstruido->tema . "<br>";

// Eliminar el fichero exportado
unlink("registro_exportado.php");

echo "Fichero temporal eliminado correctamente.";
