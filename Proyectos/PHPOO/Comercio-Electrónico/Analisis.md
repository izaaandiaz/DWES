# [Tarea] 1. Análisis

**Proyecto 2 – PHP OO: análisis del caso práctico (materiales del Ministerio de Educación y Formación Profesional)**

En el caso práctico de los materiales del MEFP, una pequeña empresa de desarrollo recibe el encargo
de crear una **aplicación web de comercio electrónico** (tienda online) programada en el lado del
servidor con PHP. Este documento analiza ese caso antes de programarlo (Tarea 2).

## 1. Objetivo

Permitir que una tienda venda sus productos por Internet: el cliente consulta el catálogo, añade
productos a un carrito, se registra o identifica, y realiza un pedido; el administrador gestiona
productos, categorías, stock y pedidos.

## 2. Actores

| Actor | Descripción |
|---|---|
| Visitante | Usuario sin identificar: navega por el catálogo y usa el carrito |
| Cliente | Usuario registrado: además, compra y consulta sus pedidos |
| Administrador | Personal de la tienda: gestiona catálogo, stock y pedidos |

## 3. Requisitos funcionales

| ID | Requisito | Actor |
|---|---|---|
| RF1 | Listar productos y filtrarlos por categoría | Visitante |
| RF2 | Ver el detalle de un producto (precio, IVA, stock) | Visitante |
| RF3 | Añadir, modificar cantidad y quitar productos del carrito | Visitante |
| RF4 | Registrarse e iniciar/cerrar sesión | Visitante / Cliente |
| RF5 | Confirmar el pedido (comprobando stock) con dirección de envío | Cliente |
| RF6 | Consultar el historial y estado de sus pedidos | Cliente |
| RF7 | Alta, baja y modificación de productos y categorías | Administrador |
| RF8 | Cambiar el estado de un pedido (pendiente → pagado → enviado → entregado / cancelado) | Administrador |
| RF9 | Aplicar cupones de descuento | Cliente |

## 4. Requisitos no funcionales

- Programado en **PHP 8 orientado a objetos**, separando lógica y presentación (**MVC**, UT5).
- El carrito se guarda en la **sesión** y la identificación usa **sesiones y contraseñas cifradas**
  con `password_hash()` (UT4).
- Los datos se guardarán en **MySQL/MariaDB** con **PDO** y consultas preparadas (UT6).
- Seguridad: validar todas las entradas, escapar las salidas con `htmlspecialchars()`, HTTPS.
- Precios con IVA (21 % general, 10 % y 4 % reducidos) y redondeo a 2 decimales.
- Interfaz responsive.

## 5. Entidades (clases) y relaciones

```
Categoria 1 ──── * Producto
Cliente (extends Usuario) 1 ──── 1 Carrito 1 ──── * LineaCarrito * ──── 1 Producto
Cliente 1 ──── * Pedido 1 ──── * LineaPedido * ──── 1 Producto
Pedido * ──── 0..1 Cupon
Administrador (extends Usuario)
Tienda: fachada que agrupa catálogo, clientes y pedidos
```

| Clase | Atributos principales | Métodos principales |
|---|---|---|
| `Categoria` | id, nombre | getters/setters |
| `Producto` | id, nombre, descripción, precio sin IVA, tipo de IVA, stock, categoría | `getPrecioConIva()`, `hayStock()`, `reducirStock()` |
| `Usuario` (abstracta) | email, hash de contraseña, nombre | `verificarPassword()`, `getRol()` |
| `Cliente` | dirección, teléfono, pedidos | `realizarPedido()` |
| `Administrador` | — | `getRol()` |
| `Carrito` | líneas | `anadir()`, `quitar()`, `cambiarCantidad()`, `getTotal()`, `vaciar()` |
| `LineaCarrito` / `LineaPedido` | producto, cantidad, precio unitario | `getSubtotal()` |
| `Pedido` | id, cliente, fecha, líneas, estado, cupón | `getBase()`, `getIva()`, `getTotal()`, `cambiarEstado()` |
| `EstadoPedido` (enum) | PENDIENTE, PAGADO, ENVIADO, ENTREGADO, CANCELADO | `puedePasarA()` |
| `Cupon` | código, % descuento, caducidad | `esValido()` |

## 6. Casos de uso principales

**Comprar**
1. El visitante añade productos al carrito.
2. Inicia sesión (o se registra).
3. Confirma el pedido: el sistema comprueba el stock de cada línea.
4. Se crea el pedido en estado *PENDIENTE*, se descuenta el stock y se vacía el carrito.
5. Excepción: si no hay stock suficiente, se avisa y no se crea el pedido.

**Gestionar pedido** – el administrador cambia el estado siguiendo el flujo permitido; un pedido
cancelado devuelve el stock.

## 7. Arquitectura (MVC)

```
public/index.php        → controlador frontal (enrutado)
src/Modelo/*.php        → clases del dominio (Tarea 2)
src/Controlador/*.php   → CatalogoController, CarritoController, PedidoController…
vistas/*.php            → plantillas HTML
```

## 8. Planificación

1. Clases del modelo y pruebas en memoria (Tarea 2 – Comercio electrónico).
2. Vistas y controladores con sesiones.
3. Persistencia con PDO y MySQL.
4. Despliegue y subida al repositorio DWES en GitHub.
