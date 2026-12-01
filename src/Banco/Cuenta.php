<?php
class Cuenta
{

    protected string $titular;
    protected float $saldo;

    public function __construct(
        string $titular,
        float  $saldo
    )
    {

        $titular = trim($titular);

        if ($titular === '') {
            throw new InvalidArgumentException(
                "El titular no puede estar vacío"
            );
        }

        if ($saldo < 0) {
            throw new InvalidArgumentException(
                "El saldo no puede ser negativo"
            );
        }

        $this->titular = $titular;
        $this->saldo = $saldo;
    }

    public function ingresar(float $cantidad): void
    {

        if ($cantidad <= 0) {
            throw new InvalidArgumentException(
                "La cantidad debe ser positiva"
            );
        }

        $this->saldo += $cantidad;
    }

    public function consultarSaldo(): float
    {
        return $this->saldo;
    }

    public function getTitular(): string
    {
        return $this->titular;
    }
}