<?php
require_once "modelo.php";
$a = new Ficha("Ana", new Direccion("Córdoba"));
$b = $a;
$c = clone $a;

echo "a === b: " . ($a === $b ? "true" : "false");
echo "<br>";
echo "a === c: " . ($a === $c ? "true" : "false");
echo "<br>";
echo "a == c: " . ($a == $c ? "true" : "false");
echo "<br>";

mudar($b, "Sevilla");
echo "Muestro a: " . $a;
echo "<br>";
echo "Muestro c: " . $c;