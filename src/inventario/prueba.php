<?php
require_once "modelo.php";
$comida=new ProductoAlimentacion("A01","Café",10,20);
$electronica=new ProductoElectronica("E01","Auriculares",50,3);
$comida->categoria="Alimentación"; $comida->marca="Local";
echo $comida."<br>Categoría: ".$comida->categoria."<br>Marca: ".$comida->marca."<br>";
echo "Extra inexistente: "; var_dump($comida->proveedor); echo "<br>";
foreach([$comida,$electronica] as $producto) echo $producto."<br>Precio final: ".number_format($producto->calcularPrecioFinal(),2)." €<br>";
$electronica->reponer(2);
echo "Stock tras reponer: ".$electronica->stock."<br>";
try { $electronica->vender(10); } catch(StockInsuficienteException $e) { echo $e->getMessage()."<br>"; }
echo "Stock final: ".$electronica->stock;
