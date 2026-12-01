<?php
require_once "SaldoInsuficienteException.php";
class CuentaCorriente extends Cuenta
{
private float $limiteDescubierto;
public function __construct($titular,$saldo,$limiteDescubierto){
    parent::__construct($titular,$saldo);
    if($limiteDescubierto < 0){
        throw new InvalidArgumentException("El límite no puede ser negativo");
    }
    $this->limiteDescubierto = $limiteDescubierto;
}
public function retirar($cantidad):void{
    if ($cantidad <= 0) {
        throw new InvalidArgumentException("La cantidad debe ser positiva");
    }
    if(!$cantidad+$this->limiteDescubierto > $this->saldo && $cantidad<=0){
        throw new SaldoInsuficienteException("El saldo no es suficiente");
    }
    $this->saldo -= $cantidad;
}
    public function resumen(): string {

        return $this->titular . " - " .
            number_format($this->saldo, 2) . " €";
    }

}