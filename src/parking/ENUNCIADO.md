# Parking — enunciado
La clase abstracta `Vehiculo` del modelo.php ya está implementada. Tiene matrícula, propietario y tarifaHora protegidas; extras privado; constructor, validaciones, `__set`, `__get`, `__toString` y `calcularPrecio()`. No modifiques esas partes.

1. Crea `Coche` y `Moto` heredando de `Vehiculo`.
2. `tipo()` devuelve `COCHE` o `MOTO`; `plazasNecesarias()` devuelve 1.
3. En prueba.php crea un coche (1234ABC, Marta, 2,50 €/h) y una moto (5678DEF, Alex, 1,50 €/h).
4. Asigna al coche los extras `color = Rosa` y `modelo = Compacto`. Muestra ambos y consulta una propiedad inexistente.
5. Muestra los vehículos con echo, recórrelos con foreach y calcula 3 horas.
6. Prueba un extra vacío y captura InvalidArgumentException.

Comprobaciones: el coche se muestra `[COCHE] 1234ABC - Marta`; 3 horas cuestan 7,50 €; una clave inexistente devuelve NULL; un extra vacío produce excepción.
