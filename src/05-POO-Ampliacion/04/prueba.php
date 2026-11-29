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
echo "Muestro a: " . $a->toString();
echo "<br>";
echo "Muestro c: " . $c-> toString();
echo "<br>";
$d = copiaEn($a, "Granada");

echo "Copia en Granada: " . $d->toString() . "<br>".PHP_EOL;
echo "<br>";
echo "Original después de copiaEn: " . $a->toString() . PHP_EOL;
echo "<br>";
echo "Propiedades públicas de a:" . PHP_EOL;
foreach ($a as $propiedad => $valor) {
    if ($valor instanceof Direccion) {
        echo $propiedad . ": " . $valor->ciudad . PHP_EOL;
    } else {
        echo $propiedad . ": " . $valor . PHP_EOL;
    }
}
echo "<br>";
$t1 = new Testigo();
$t2 = $t1;

unset($t1);
echo "Todavía existe t2" . PHP_EOL;
echo "<br>";
unset($t2);
echo "Fin" . PHP_EOL;
