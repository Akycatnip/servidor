<?php
spl_autoload_register(function ($clase){
    $prefijo = "Centro\\";

    //cargamos las clases q pertenezcan a Centros
    if(strpos($clase, $prefijo) !== 0){//si el string esta en la posicion 0
        return;
    }
    $nombreClase = substr($clase, strlen($prefijo));
    $ruta = __DIR__ . "/src/" . str_replace( "\\", "/", $nombreClase) . ".php";
    if(file_exists($ruta)){
        require_once $ruta;
    }
});