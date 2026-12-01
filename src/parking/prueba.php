<?php
require_once "modelo.php";
$coche=new Coche("1234ABC","Marta",2.50);
$moto=new Moto("5678DEF","Alex",1.50);
$coche->color="Rosa";
$coche->modelo="Compacto";
echo $coche."<br>Color: ".$coche->color."<br>Modelo: ".$coche->modelo."<br>";
echo "Extra inexistente: "; var_dump($coche->seguro); echo "<br>";
foreach ([$coche,$moto] as $vehiculo) {
    echo $vehiculo." | Plazas: ".$vehiculo->plazasNecesarias()."<br>";
    echo "3 horas: ".$vehiculo->calcularPrecio(3)." €<br>";
}
try { $coche->color=""; } catch (InvalidArgumentException $e) { echo $e->getMessage(); }
