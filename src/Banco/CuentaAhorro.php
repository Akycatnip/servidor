<?php
class CuentaAhorro extends Cuenta
{
    private float $interes;

    public function __construct(string $titular, float $saldo, float $interes)
    {
        parent::__construct($titular, $saldo);
        if($interes < 0) {
            throw new InvalidArgumentException("El interés no puede ser negativo");

        }
        $this -> interes = $interes;
    }
    public function aplicarInteres():void{
        $this->saldo += $this->saldo *($this->interes/100);
    }
    public function retirar(float $cantidad):void{
        if($cantidad<=0){
            throw new InvalidArgumentException("No se puede retirar una cantidad negativa");
        }else if($cantidad>$this->saldo){
            throw new SaldoInsuficienteException("No hay saldo suficiente para hacer esa retirada");
        }$this->saldo -= $cantidad;
    }
    public function resumen(): string {
        return $this->titular . " - " .
            number_format($this->saldo, 2) . " €";
    }
}