<?php
// app/Category.php
class Category
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT id, nombre FROM categorias WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $nombre): bool
    {
        $stmt = $this->db->prepare("INSERT INTO categorias (nombre) VALUES (:nombre)");
        return $stmt->execute(['nombre' => $nombre]);
    }

    public function update(int $id, string $nombre): bool
    {
        $stmt = $this->db->prepare("UPDATE categorias SET nombre = :nombre WHERE id = :id");
        return $stmt->execute(['nombre' => $nombre, 'id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM categorias WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getProductCount(int $categoryId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(id) as count FROM productos WHERE categoria_id = :cat");
        $stmt->execute(['cat' => $categoryId]);
        $result = $stmt->fetch();
        return (int)$result['count'];
    }
}
