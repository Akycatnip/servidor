<?php
class StockInsuficienteException extends RuntimeException {}
abstract class Producto {
    protected string $codigo;
    protected string $nombre;
    protected float $precio;
    protected int $stock;
    private array $extras=[];
    public function __construct(string $codigo,string $nombre,float $precio,int $stock) {
        if(trim($codigo)==='' || trim($nombre)==='' || $precio<=0 || $stock<0) throw new InvalidArgumentException("Datos de producto no válidos.");
        $this->codigo=trim($codigo); $this->nombre=trim($nombre); $this->precio=$precio; $this->stock=$stock;
    }
    public function __set(string $clave,mixed $valor): void {
        if(!in_array($clave,["categoria","marca"],true) || !is_string($valor) || trim($valor)==='') throw new InvalidArgumentException("Extra no válido.");
        $this->extras[$clave]=trim($valor);
    }
    public function __get(string $clave): mixed { return $this->extras[$clave] ?? null; }
    public function __toString(): string { return "[".$this->tipo()."] ".$this->codigo." - ".$this->nombre." | ".number_format($this->precio,2)." € | Stock: ".$this->stock; }
    public function reponer(int $cantidad): void {
        if($cantidad<=0) throw new InvalidArgumentException("Cantidad a reponer debe ser positiva.");
        $this->stock+=$cantidad;
    }
    public function vender(int $cantidad): void {
        if($cantidad<=0) throw new InvalidArgumentException("Cantidad a vender debe ser positiva.");
        if($cantidad>$this->stock) throw new StockInsuficienteException("No hay stock suficiente.");
        $this->stock-=$cantidad;
    }
    abstract public function tipo(): string;
    abstract public function calcularPrecioFinal(): float;
}
class ProductoAlimentacion extends Producto {
    public function tipo(): string { return "ALIMENTACION"; }
    public function calcularPrecioFinal(): float { return $this->precio*1.04; }
}
class ProductoElectronica extends Producto {
    public function tipo(): string { return "ELECTRONICA"; }
    public function calcularPrecioFinal(): float { return $this->precio*1.21; }
}
