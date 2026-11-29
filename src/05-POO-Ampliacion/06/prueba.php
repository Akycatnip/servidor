<?php
require_once "modelo.php";

//inicializamos con 5 plazas
$reserva = new Reserva(5);

//reservar 2,0 y 4
$intentos = [2, 0, 4];

foreach ($intentos as $cantidad) {
    try {
        try {
            $reserva->reservar($cantidad);
        } catch (PlazasAgotadasException $e) {
            echo "Incidencia registrada" . PHP_EOL;
            echo "<br>";
            throw $e;
        }
    } catch (InvalidArgumentException $e) {
        echo "Error de dato: " . $e->getMessage() . PHP_EOL;
        echo "<br>";
    } catch (PlazasAgotadasException $e) {
        echo "Error de disponibilidad: " . $e->getMessage() . PHP_EOL;
        echo "<br>";
    } finally {
        echo "Plazas disponibles: " . $reserva->disponibles() . PHP_EOL;
        echo "<br>";
    }
}

$reserva2 = new Reserva(6);
$serializada =serialize($reserva2);