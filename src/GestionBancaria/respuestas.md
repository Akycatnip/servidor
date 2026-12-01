# Respuestas teóricas

## 1. ¿Por qué CuentaBancaria es abstracta?

Es abstracta porque representa una cuenta bancaria general y obliga a las clases hijas a implementar los métodos `retirar()` y `tipo()`.

No se puede crear un objeto directamente con `new CuentaBancaria(...)`. PHP mostraría un error porque una clase abstracta no se puede instanciar.

Si una clase hija no implementa todos los métodos abstractos, esa clase también tendrá que declararse abstracta. Si no lo hace, PHP dará un error.

## 2. ¿Cuándo se ejecutan __get y __set?

- `__set()` se ejecuta cuando intentamos asignar un valor a una propiedad inaccesible o inexistente.
- `__get()` se ejecuta cuando intentamos leer una propiedad inaccesible o inexistente.

Si `$extras` fuera `public`, podríamos acceder directamente a ese array, pero eso no significa que `$cc->alias` se guarde automáticamente dentro de `$extras`. Sería una propiedad distinta. Además, se perderían las validaciones de `__set()`.

## 3. Orden de catch y función de finally

Sí, el orden importa cuando una excepción hereda de otra. Hay que colocar primero la excepción más específica y después la más general.

Por ejemplo, `SaldoInsuficienteException` hereda de `RuntimeException`. Por eso, si capturamos ambas, debemos poner primero `SaldoInsuficienteException` y después `RuntimeException`. Si ponemos antes la general, la específica quedaría inaccesible.

`finally` se ejecuta siempre, tanto si la operación termina correctamente como si se produce una excepción. En este ejercicio sirve para mostrar siempre el saldo después de cada intento.

## 4. ¿Por qué hereda de RuntimeException?

Porque quedarse sin saldo no significa que se haya introducido un argumento incorrecto. La cantidad puede ser válida, pero la cuenta no dispone de dinero suficiente para realizar la operación.

`InvalidArgumentException` se utiliza cuando el argumento recibido no cumple las condiciones, por ejemplo, una cantidad negativa.
