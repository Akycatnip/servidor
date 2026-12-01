<?php

require_once "modelo.php";

$cc = new CuentaCorriente("ES10", 100);
$ca = new CuentaAhorro("ES20", 500, 200);

// Propiedades mágicas
$cc->alias = " Nómina ";
$cc->sucursal = "Córdoba Centro";

echo "Alias: " . $cc->alias . "<br>";
echo "Sucursal: " . $cc->sucursal . "<br>";
echo "Gestor: ";
var_dump($cc->gestor);
echo "<br><br>";

// Mostrar las cuentas
echo $cc . "<br>";
echo $ca . "<br><br>";

// Intentos de retirada en la cuenta de ahorro
$intentos = [150, 250, -10, 400];

foreach ($intentos as $cantidad) {
    echo "Intentando retirar " . $cantidad . " €<br>";

    try {
        $ca->retirar($cantidad);
        echo "Retirada realizada.<br>";
    } catch (InvalidArgumentException $e) {
        echo "Error de argumento: " . $e->getMessage() . "<br>";
    } catch (SaldoInsuficienteException $e) {
        echo "Error de saldo: " . $e->getMessage() . "<br>";
    } finally {
        echo "Saldo actual: " . $ca->saldo() . " €<br><br>";
    }
}

// Propiedad mágica no permitida
try {
    $cc->pin = "1234";
} catch (InvalidArgumentException $e) {
    echo "Error al asignar PIN: " . $e->getMessage() . "<br>";
}
