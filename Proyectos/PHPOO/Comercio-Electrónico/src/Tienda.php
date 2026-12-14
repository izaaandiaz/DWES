<?php
declare(strict_types=1);
require_once __DIR__ . '/Producto.php';
require_once __DIR__ . '/Carrito.php';
require_once __DIR__ . '/Pedido.php';
require_once __DIR__ . '/Administrador.php';

/** Fachada de la tienda: catálogo, usuarios y pedidos. */
class Tienda
{
    /** @var Categoria[] */ private array $categorias = [];
    /** @var Producto[] */  private array $productos = [];
    /** @var Usuario[] */   private array $usuarios = [];
    /** @var Pedido[] */    private array $pedidos = [];
    /** @var Cupon[] */     private array $cupones = [];

    public function __construct(private string $nombre) {}

    public function getNombre(): string { return $this->nombre; }

    public function anadirCategoria(Categoria $c): void { $this->categorias[$c->getId()] = $c; }
    public function anadirProducto(Producto $p): void { $this->productos[$p->getId()] = $p; }
    public function anadirCupon(Cupon $c): void { $this->cupones[$c->getCodigo()] = $c; }
    public function eliminarProducto(int $id): void { unset($this->productos[$id]); }

    public function getCategorias(): array { return $this->categorias; }
    public function getProducto(int $id): ?Producto { return $this->productos[$id] ?? null; }
    public function getPedidos(): array { return $this->pedidos; }

    /** @return Producto[] */
    public function getProductos(?int $idCategoria = null): array
    {
        return array_values(array_filter($this->productos, fn(Producto $p) => $idCategoria === null || $p->getCategoria()->getId() === $idCategoria));
    }

    public function registrar(Usuario $usuario): void
    {
        if (isset($this->usuarios[$usuario->getEmail()])) throw new RuntimeException("Ya existe un usuario con ese email");
        $this->usuarios[$usuario->getEmail()] = $usuario;
    }

    public function login(string $email, string $password): ?Usuario
    {
        $u = $this->usuarios[strtolower($email)] ?? null;
        return $u && $u->verificarPassword($password) ? $u : null;
    }

    /** Convierte el carrito en pedido: comprueba stock, lo descuenta y vacía el carrito. */
    public function realizarPedido(Cliente $cliente, Carrito $carrito, ?string $codigoCupon = null): Pedido
    {
        if ($carrito->estaVacio()) throw new RuntimeException("El carrito está vacío");
        foreach ($carrito->getLineas() as $l) {
            if (!$l->getProducto()->hayStock($l->getCantidad())) {
                throw new RuntimeException("Stock insuficiente de {$l->getProducto()->getNombre()}");
            }
        }
        $cupon = null;
        if ($codigoCupon) {
            $cupon = $this->cupones[strtoupper($codigoCupon)] ?? throw new InvalidArgumentException("Cupón inexistente");
        }
        $pedido = new Pedido($cliente, $carrito->getLineas(), $cliente->getDireccion(), $cupon);
        foreach ($carrito->getLineas() as $l) $l->getProducto()->reducirStock($l->getCantidad());
        $cliente->anadirPedido($pedido);
        $this->pedidos[$pedido->getId()] = $pedido;
        $carrito->vaciar();
        return $pedido;
    }
}
