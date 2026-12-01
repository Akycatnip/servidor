<?php
class PlazaNoDisponibleException extends RuntimeException {}
abstract class Vehiculo {
    protected string $matricula;
    protected string $propietario;
    protected float $tarifaHora;
    private array $extras = [];

    public function __construct(string $matricula, string $propietario, float $tarifaHora) {
        if (trim($matricula)==='' || trim($propietario)==='' || $tarifaHora<=0) throw new InvalidArgumentException("Datos del vehículo no válidos.");
        $this->matricula=strtoupper(trim($matricula)); $this->propietario=trim($propietario); $this->tarifaHora=$tarifaHora;
    }
    public function __set(string $clave, mixed $valor): void {
        if (!in_array($clave, ["color","modelo"], true) || !is_string($valor) || trim($valor)==='') throw new InvalidArgumentException("Extra no válido.");
        $this->extras[$clave]=trim($valor);
    }
    public function __get(string $clave): mixed { return $this->extras[$clave] ?? null; }
    public function __toString(): string { return "[".$this->tipo()."] ".$this->matricula." - ".$this->propietario; }
    public function calcularPrecio(int $horas): float {
        if ($horas<=0) throw new InvalidArgumentException("Las horas deben ser positivas.");
        return $horas*$this->tarifaHora;
    }
    abstract public function tipo(): string;
    abstract public function plazasNecesarias(): int;
}
class Coche extends Vehiculo {
    public function tipo(): string { return "COCHE"; }
    public function plazasNecesarias(): int { return 1; }
}
class Moto extends Vehiculo {
    public function tipo(): string { return "MOTO"; }
    public function plazasNecesarias(): int { return 1; }
}
