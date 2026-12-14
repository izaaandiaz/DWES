# Proyecto 2 – PHP OO: Comercio electrónico

Clases para un sitio web de comercio electrónico (ver el análisis en `Analisis.md`).

```
src/
├── Categoria.php
├── Producto.php        precio sin IVA, tipos de IVA 21/10/4 %, stock
├── Usuario.php         abstracta: email, password_hash/verify
├── Cliente.php         extends Usuario
├── Administrador.php   extends Usuario
├── Linea.php           línea de carrito/pedido (precio congelado)
├── Carrito.php         implements Countable
├── EstadoPedido.php    enum con el flujo de estados permitido
├── Cupon.php
├── Pedido.php          base, IVA, descuento, total, cambio de estado (cancelar devuelve stock)
└── Tienda.php          catálogo, usuarios, login y realizarPedido()
datos.php               datos de prueba en memoria
index.php               tienda web (catálogo, carrito en sesión, login, compra)
prueba.php              prueba de las clases por consola
```

- Web: `php -S localhost:8000` → http://localhost:8000 (cliente@ejemplo.com / cliente1234, cupón DWES10)
- Consola: `php prueba.php`
