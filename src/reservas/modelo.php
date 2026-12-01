<?php
class ReservaNoDisponibleException extends RuntimeException {}
abstract class Reserva {
    protected string $codigo;
    protected string $cliente;
    protected int $personas;
    private array $extras=[];
    public function __construct(string $codigo,string $cliente,int $personas) {
        if(trim($codigo)==='' || trim($cliente)==='' || $personas<=0) throw new InvalidArgumentException("Datos de reserva no válidos.");
        $this->codigo=trim($codigo); $this->cliente=trim($cliente); $this->personas=$personas;
    }
    public function __set(string $clave,mixed $valor): void {
        if(!in_array($clave,["observaciones","zona"],true) || !is_string($valor) || trim($valor)==='') throw new InvalidArgumentException("Extra no válido.");
        $this->extras[$clave]=trim($valor);
    }
    public function __get(string $clave): mixed { return $this->extras[$clave] ?? null; }
    public function __toString(): string { return "[".$this->tipo()."] Reserva ".$this->codigo." - ".$this->cliente; }
    public function cambiarPersonas(int $personas): void {
        if($personas<=0) throw new InvalidArgumentException("Personas debe ser positivo.");
        $this->personas=$personas;
    }
    abstract public function tipo(): string;
    abstract public function precio(): float;
}
class ReservaMesa extends Reserva {
    public function tipo(): string { return "MESA"; }
    public function precio(): float { return $this->personas*5; }
}
class ReservaSala extends Reserva {
    private float $precioFijo;
    public function __construct(string $codigo,string $cliente,int $personas,float $precioFijo) {
        parent::__construct($codigo,$cliente,$personas);
        if($precioFijo<=0) throw new InvalidArgumentException("Precio fijo debe ser positivo.");
        $this->precioFijo=$precioFijo;
    }
    public function tipo(): string { return "SALA"; }
    public function precio(): float { return $this->precioFijo; }
}
