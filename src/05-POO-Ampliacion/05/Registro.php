<?php
class Registro
{
    private array $datos = [];


    public function __set(string $nombre, mixed $valor): void
    {
        if ($nombre !== "tema" && $nombre !== "idioma") {
            throw new InvalidArgumentException("Propiedad no permitida: " . $nombre);
        }

        if (!is_string($valor) || trim($valor) === "") {
            throw new InvalidArgumentException("El valor debe ser una cadena no vacía");
        }

        $this->datos[$nombre] = trim($valor);
    }
}