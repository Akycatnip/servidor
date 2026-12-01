# Sistema de reservas — enunciado
La clase abstracta `Reserva` ya está implementada. Tiene código, cliente y personas protegidas; extras privado; constructor, validaciones, métodos mágicos `__set`, `__get`, `__toString` y `cambiarPersonas()`. No modifiques esas partes.

1. Crea `ReservaMesa` y `ReservaSala`.
2. Mesa: tipo `MESA`, precio de 5 € por persona.
3. Sala: recibe además un precio fijo positivo; tipo `SALA`, precio igual al importe fijo.
4. Crea una mesa R001 para Marta, 4 personas; y una sala R002 para Luis, 10 personas, precio fijo 80 €.
5. Asigna a la mesa los extras `zona = Terraza` y `observaciones = Junto a la ventana`.
6. Muestra extras, consulta propiedad inexistente, muestra objetos con echo y recorre con foreach.
7. Prueba cambiar personas a 0 y guardar un extra vacío. Captura las excepciones.

Comprobaciones: mesa 20 €; sala 80 €; clave inexistente NULL; las dos operaciones inválidas lanzan InvalidArgumentException.
