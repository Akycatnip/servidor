
<?php

require_once "modelo.php";

// Función polimórfica
function mostrarVehiculo(Vehiculo $vehiculo): void {
    echo $vehiculo->resumen() . PHP_EOL;
}


// =====================================
// 1. CREAR Y MOSTRAR VEHÍCULOS
// =====================================

echo "=== VEHÍCULOS ===" . PHP_EOL;

$coche = new Coche("1234ABC", 3);
$furgoneta = new Furgoneta("5678DEF", 2, 15);

$vehiculos = [$coche, $furgoneta];

foreach ($vehiculos as $vehiculo) {
    mostrarVehiculo($vehiculo);
}


// =====================================
// 2. AMPLIACIONES Y EXCEPCIONES
// =====================================

echo PHP_EOL . "=== AMPLIACIONES ===" . PHP_EOL;

$ampliaciones = [2, 0, 7];

foreach ($ampliaciones as $ampliacion) {

    try {

        // TRY INTERNO
        try {

            $coche->ampliarAlquiler($ampliacion);

            echo "Ampliación de $ampliacion días correcta" . PHP_EOL;

        } catch (LimiteDiasException $e) {

            echo "Incidencia registrada" . PHP_EOL;

            // Relanzamos la excepción
            throw $e;
        }

    } catch (InvalidArgumentException $e) {

        echo "Error de dato: " . $e->getMessage() . PHP_EOL;

    } catch (LimiteDiasException $e) {

        echo "Error de límite: " . $e->getMessage() . PHP_EOL;

    } finally {

        echo "Días totales: " . $coche->getDias() . PHP_EOL;
    }
}


// =====================================
// 3. MÉTODOS MÁGICOS
// =====================================

echo PHP_EOL . "=== MÉTODOS MÁGICOS ===" . PHP_EOL;

$coche->color = " rojo ";

echo "Color: " . $coche->color . PHP_EOL;

echo $coche . PHP_EOL;


// =====================================
// 4. ERRORES CONTROLADOS
// =====================================

echo PHP_EOL . "=== ERRORES CONTROLADOS ===" . PHP_EOL;

// Propiedad no permitida
try {

    $coche->marca = "Ford";

} catch (InvalidArgumentException $e) {

    echo "Error de propiedad: " . $e->getMessage() . PHP_EOL;
}


// Color vacío
try {

    $coche->color = "   ";

} catch (InvalidArgumentException $e) {

    echo "Error de color: " . $e->getMessage() . PHP_EOL;
}


// Matrícula vacía
try {

    new Coche("", 3);

} catch (InvalidArgumentException $e) {

    echo "Error de matrícula: " . $e->getMessage() . PHP_EOL;
}


// Suplemento negativo
try {

    new Furgoneta("9999XYZ", 2, -5);

} catch (InvalidArgumentException $e) {

    echo "Error de suplemento: " . $e->getMessage() . PHP_EOL;
}
