<?php
require_once "Cuenta.php";
require_once "CuentaCorriente.php";
require_once "CuentaAhorro.php";


$cuenta1 = new CuentaAhorro("Marta",1000,2 );
$cuenta2 = new CuentaCorriente("Nero", 500, 200);

$cuenta1->aplicarInteres();
echo "Saldo cuenta ahorro: " . $cuenta1->consultarSaldo() . "<br>";

$cuenta1->retirar(300);
echo "Saldo cuenta ahorro: " . $cuenta1->consultarSaldo() . "<br>";
$cuenta1->retirar(200);
echo "Saldo cuenta ahorro: " . $cuenta1->consultarSaldo() . "<br>";


try {
    $cuenta2->retirar(600);
    echo "Retirada realizada correctamente<br>";
} catch (SaldoInsuficienteException $e) {
    echo $e->getMessage() . "<br>";
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "<br>";
}
$cuenta1->retirar(200);
echo "Saldo cuenta ahorro: " . $cuenta1->consultarSaldo() . "<br>";
$saldo1 = $cuenta1->consultarSaldo();
$saldo2 = $cuenta2->consultarSaldo();

echo($saldo1 - $saldo2);

$cuentas = [$cuenta1, $cuenta2];

foreach ($cuentas as $cuenta) {
    echo $cuenta->resumen() . "<br>";
}
