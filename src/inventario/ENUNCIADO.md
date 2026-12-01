# Productos e inventario — enunciado
La clase abstracta `Producto` ya está implementada. Tiene código, nombre, precio y stock protegidos; extras privado; constructor, validaciones, métodos mágicos `__set`, `__get`, `__toString`, y métodos `reponer()` y `vender()`. No modifiques esas partes.

1. Crea `ProductoAlimentacion` y `ProductoElectronica`.
2. Tipo: `ALIMENTACION` o `ELECTRONICA`.
3. Alimentación aplica un incremento del 4 %; electrónica aplica un incremento del 21 %.
4. Crea café A01 (10 €, stock 20) y auriculares E01 (50 €, stock 3).
5. Asigna al café extras `categoria = Alimentación` y `marca = Local`. Muestra ambos y consulta extra inexistente.
6. Muestra los productos con echo, recórrelos con foreach y muestra precio final.
7. Repón 2 unidades de auriculares e intenta vender 10. Captura StockInsuficienteException y muestra el stock final.

Comprobaciones: café 10,40 €; auriculares 60,50 €; stock tras reposición 5; venta de 10 falla y stock sigue en 5; extra inexistente NULL.
