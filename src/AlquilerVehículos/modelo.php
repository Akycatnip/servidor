
<?php

abstract class Vehiculo {

    private string $matricula;
    protected int $dias;

    public const TARIFA_BASE = 20.0;

    public function __construct(string $matricula, int $dias) {

        $matricula = trim($matricula);

        if ($matricula === "") {
            throw new InvalidArgumentException("La matrícula no puede estar vacía");
        }

        if ($dias <= 0) {
            throw new InvalidArgumentException("Los días deben ser positivos");
        }

        $this->matricula = $matricula;
        $this->dias = $dias;
    }

    abstract public function calcularPrecio(): float;

    final public function resumen(): string {

        return $this->matricula . " - " . $this->dias .
            " días - " .
            number_format($this->calcularPrecio(), 2, ".", "") .
            " EUR";
    }

    public function getDias(): int {
        return $this->dias;
    }
}

class LimiteDiasException extends RuntimeException {
}

class Coche extends Vehiculo {

    private string $color = "blanco";

    public function calcularPrecio(): float {
        return self::TARIFA_BASE * $this->dias;
    }

    public function ampliarAlquiler(int $diasExtra): void {

        if ($diasExtra <= 0) {
            throw new InvalidArgumentException("Los días extra deben ser positivos");
        }

        if ($this->dias + $diasExtra > 10) {
            throw new LimiteDiasException("No se pueden superar 10 días");
        }

        $this->dias += $diasExtra;
    }

    public function __set(string $nombre, mixed $valor): void {

        if ($nombre !== "color") {
            throw new InvalidArgumentException("Propiedad no permitida");
        }

        if (!is_string($valor) || trim($valor) === "") {
            throw new InvalidArgumentException("El color debe ser un texto no vacío");
        }

        $this->color = trim($valor);
    }

    public function __get(string $nombre): mixed {

        if ($nombre === "color") {
            return $this->color;
        }

        return null;
    }

    public function __toString(): string {
        return $this->resumen();
    }
}

final class Furgoneta extends Coche {

    private float $suplemento;

    public function __construct(
        string $matricula,
        int $dias,
        float $suplemento
    ) {

        parent::__construct($matricula, $dias);

        if ($suplemento < 0) {
            throw new InvalidArgumentException("El suplemento no puede ser negativo");
        }

        $this->suplemento = $suplemento;
    }

    public function calcularPrecio(): float {
        return parent::calcularPrecio() + $this->suplemento;
    }
}
