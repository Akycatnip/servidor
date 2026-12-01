<?php

class SaldoInsuficienteException extends RuntimeException
{
}

abstract class CuentaBancaria
{
    protected string $iban;
    protected float $saldo;
    protected array $extras = [];

    public function __construct(string $iban, float $saldoInicial)
    {
        if (trim($iban) === '') {
            throw new InvalidArgumentException("El IBAN no puede estar vacío.");
        }

        if ($saldoInicial < 0) {
            throw new InvalidArgumentException("El saldo inicial no puede ser negativo.");
        }

        $this->iban = trim($iban);
        $this->saldo = $saldoInicial;
    }

    public function saldo(): float
    {
        return $this->saldo;
    }

    public function ingresar(float $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException("La cantidad debe ser positiva.");
        }

        $this->saldo += $cantidad;
    }

    public function __set(string $clave, mixed $valor): void
    {
        if (!in_array($clave, ["alias", "sucursal"], true)) {
            throw new InvalidArgumentException("Propiedad no permitida.");
        }

        if (!is_string($valor) || trim($valor) === '') {
            throw new InvalidArgumentException("El valor debe ser un texto no vacío.");
        }

        $this->extras[$clave] = trim($valor);
    }

    public function __get(string $clave): mixed
    {
        return $this->extras[$clave] ?? null;
    }

    public function __toString(): string
    {
        return "[" . $this->tipo() . "] " . $this->iban . ": " . $this->saldo . " €";
    }

    abstract public function retirar(float $cantidad): void;

    abstract public function tipo(): string;
}

class CuentaCorriente extends CuentaBancaria
{
    public const COMISION = 1.5;

    public function tipo(): string
    {
        return "CORRIENTE";
    }

    public function retirar(float $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException("La cantidad debe ser positiva.");
        }

        if ($cantidad + self::COMISION > $this->saldo) {
            throw new SaldoInsuficienteException("No hay saldo suficiente para cubrir la retirada y la comisión.");
        }

        $this->saldo -= $cantidad + self::COMISION;
    }
}

class CuentaAhorro extends CuentaBancaria
{
    private float $limiteRetirada;

    public function __construct(string $iban, float $saldoInicial, float $limiteRetirada)
    {
        parent::__construct($iban, $saldoInicial);

        if ($limiteRetirada <= 0) {
            throw new InvalidArgumentException("El límite de retirada debe ser mayor que cero.");
        }

        $this->limiteRetirada = $limiteRetirada;
    }

    public function tipo(): string
    {
        return "AHORRO";
    }

    public function retirar(float $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException("La cantidad debe ser positiva.");
        }

        if ($cantidad > $this->limiteRetirada) {
            throw new InvalidArgumentException("La cantidad supera el límite por operación.");
        }

        if ($cantidad > $this->saldo) {
            throw new SaldoInsuficienteException("No hay saldo suficiente.");
        }

        $this->saldo -= $cantidad;
    }
}
