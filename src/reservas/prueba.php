<?php
require_once "modelo.php";
$mesa=new ReservaMesa("R001","Marta",4);
$sala=new ReservaSala("R002","Luis",10,80);
$mesa->zona="Terraza"; $mesa->observaciones="Junto a la ventana";
echo $mesa."<br>Zona: ".$mesa->zona."<br>Observaciones: ".$mesa->observaciones."<br>";
echo "Extra inexistente: "; var_dump($mesa->telefono); echo "<br>";
foreach([$mesa,$sala] as $reserva) echo $reserva." | Personas: ".$reserva->personas." | Precio: ".$reserva->precio()." €<br>";
try { $mesa->cambiarPersonas(0); } catch(InvalidArgumentException $e) { echo $e->getMessage()."<br>"; }
try { $mesa->zona="   "; } catch(InvalidArgumentException $e) { echo $e->getMessage()."<br>"; }
