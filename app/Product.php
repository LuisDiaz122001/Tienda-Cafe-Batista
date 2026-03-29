<?php
// app/Product.php
class Product {
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM productos ORDER BY id DESC LIMIT 20");
        return $stmt->fetchAll();
    }

    public function getTop(int $count = 8): array
    {
        $stmt = $this->db->query("SELECT * FROM productos ORDER BY ventas DESC LIMIT " . (int)$count);
        return $stmt->fetchAll();
    }

    public function getByCategory(int $categoryId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE categoria_id = :cat");
        $stmt->execute(['cat' => $categoryId]);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $producto = $stmt->fetch();
        return $producto ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO productos (nombre, descripcion, precio, precio_anterior, descuento, stock, categoria_id, imagen, ventas, creado_at) VALUES (:nombre, :descripcion, :precio, :precio_anterior, :descuento, :stock, :categoria_id, :imagen, 0, NOW())"
        );
        return $stmt->execute([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'precio' => $data['precio'],
            'precio_anterior' => $data['precio_anterior'] ?: null,
            'descuento' => $data['descuento'] ?: null,
            'stock' => $data['stock'],
            'categoria_id' => $data['categoria_id'] ?: null,
            'imagen' => $data['imagen'] ?: null,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE productos SET nombre = :nombre, descripcion = :descripcion, precio = :precio, precio_anterior = :precio_anterior, descuento = :descuento, stock = :stock, categoria_id = :categoria_id, imagen = :imagen WHERE id = :id"
        );
        return $stmt->execute([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'precio' => $data['precio'],
            'precio_anterior' => $data['precio_anterior'] ?: null,
            'descuento' => $data['descuento'] ?: null,
            'stock' => $data['stock'],
            'categoria_id' => $data['categoria_id'] ?: null,
            'imagen' => $data['imagen'] ?: null,
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM productos WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
