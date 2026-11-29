<?php
class Registro
{
    private array $datos = [];

    //intercepta escritura
    //asignar una propiedad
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


    //intercepta lectura
    //leer una propiedad
    public function __get(string $nombre): mixed{
        return $this->datos[$nombre]??null;
    }



    //consulta de existencia
    //comprobar si existe
    public function __isset(string $nombre): bool{
        return isset($this->datos[$nombre]);
    }



    //eliminación de propiedades inaccesibles
    //eliminar datos
    public function __unset(string $nombre): void{
        unset($this->datos[$nombre]);
    }



    //permitir llamadas a metodos q no existen
    //simular obtener()
    public function __call(string $nombre, array $argumentos): mixed
    {
        if ($nombre === "obtener" && count($argumentos) === 1 && is_string($argumentos[0])) {
            return $this->datos[$argumentos[0]] ?? null;
        }

        throw new BadMethodCallException("Llamada no permitida: " . $nombre);
    }



    //llamar a un metodo estatico q no existe
    //simular crear()
    public static function __callStatic(string $nombre, array $argumentos): mixed
    {
        if ($nombre === "crear" && count($argumentos) === 0) {
            return new self();
        }

        throw new BadMethodCallException("Llamada estática no permitida: " . $nombre);
    }



    //que puedas utilizar el objeto como si fuera una funcion
    //leer una clave
    public function __invoke(string $clave): mixed
    {
        return $this->datos[$clave] ?? null;
    }



    //q al imprimir el metodo se muestre el contenido en json
    //imprimir el objeto en texto
    public function __toString(): string
    {
        return json_encode($this->datos);
    }



    //q cuando hagas un var_dump() solo aparezca cuantos elementos tiene
    public function __debugInfo(): array
    {
        return ["cantidad" => count($this->datos)];
    }



    //reconstruir el objeto desde var_export
    //var_export es una funcion de php q devuelve una representacion
    //del contenido en una variable formato php
    public static function __set_state(array $datos): Registro
    {
        $registro = new self();
        $registro->datos = $datos["datos"] ?? [];

        return $registro;
    }

}