<?php
// app/Cart.php
class Cart
{
    private PDO $db;
    private const SESSION_KEY = 'cart';

    public function __construct(PDO $db)
    {
        $this->db = $db;
        if (!isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [];
        }
    }

    public function add(int $productId, int $quantity = 1): bool
    {
        // Verificar que el producto existe
        $stmt = $this->db->prepare("SELECT id, precio FROM productos WHERE id = :id");
        $stmt->execute(['id' => $productId]);
        $product = $stmt->fetch();

        if (!$product) {
            return false;
        }

        // Si ya existe, incrementar cantidad
        if (isset($_SESSION[self::SESSION_KEY][$productId])) {
            $_SESSION[self::SESSION_KEY][$productId]['cantidad'] += $quantity;
        } else {
            $_SESSION[self::SESSION_KEY][$productId] = [
                'producto_id' => $productId,
                'cantidad' => $quantity,
                'precio' => $product['precio'],
            ];
        }

        return true;
    }

    public function remove(int $productId): bool
    {
        if (isset($_SESSION[self::SESSION_KEY][$productId])) {
            unset($_SESSION[self::SESSION_KEY][$productId]);
            return true;
        }
        return false;
    }

    public function update(int $productId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return $this->remove($productId);
        }

        if (isset($_SESSION[self::SESSION_KEY][$productId])) {
            $_SESSION[self::SESSION_KEY][$productId]['cantidad'] = $quantity;
            return true;
        }
        return false;
    }

    public function getItems(): array
    {
        $items = [];
        $cart = $_SESSION[self::SESSION_KEY] ?? [];

        foreach ($cart as $productId => $item) {
            $stmt = $this->db->prepare("SELECT id, nombre, imagen FROM productos WHERE id = :id");
            $stmt->execute(['id' => $productId]);
            $product = $stmt->fetch();

            if ($product) {
                $items[] = [
                    'producto_id' => $productId,
                    'nombre' => $product['nombre'],
                    'imagen' => $product['imagen'],
                    'cantidad' => $item['cantidad'],
                    'precio' => (float)$item['precio'],
                    'subtotal' => (float)$item['precio'] * $item['cantidad'],
                ];
            }
        }

        return $items;
    }

    public function getTotal(): float
    {
        $total = 0;
        $cart = $_SESSION[self::SESSION_KEY] ?? [];

        foreach ($cart as $item) {
            $total += (float)$item['precio'] * $item['cantidad'];
        }

        return $total;
    }

    public function getCount(): int
    {
        $count = 0;
        $cart = $_SESSION[self::SESSION_KEY] ?? [];

        foreach ($cart as $item) {
            $count += $item['cantidad'];
        }

        return $count;
    }

    public function clear(): void
    {
        $_SESSION[self::SESSION_KEY] = [];
    }

    public function isEmpty(): bool
    {
        return empty($_SESSION[self::SESSION_KEY]);
    }
}
