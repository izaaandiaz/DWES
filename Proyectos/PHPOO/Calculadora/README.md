# Proyectos / Calculadora

Calculadora web en PHP orientado a objetos.

- `src/Calculadora.php`: clase base con suma, resta, multiplicación y división (control de división entre 0) e historial.
- `src/CalculadoraCientifica.php`: `extends Calculadora`; añade módulo, potencia, raíz, logaritmos, exponencial, trigonometría (en grados), factorial y las constantes `PI` y `E`.
- `index.php`: formulario que usa la calculadora estándar o la científica (`?modo=cientifica`) y guarda las últimas 10 operaciones en la sesión.

Ejecutar: `php -S localhost:8000` y abrir http://localhost:8000
