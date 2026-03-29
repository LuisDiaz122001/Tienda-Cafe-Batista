<?php
// app/Review.php
class Review {
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->ensureTableExists();
    }

    private function ensureTableExists(): void
    {
        $this->db->exec("CREATE TABLE IF NOT EXISTS reviews (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT NOT NULL,
            producto_id INT NOT NULL,
            rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
            comentario TEXT NULL,
            creado_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
            FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
        )");
    }

    public function create(int $usuarioId, int $productoId, int $rating, string $comentario): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO reviews (usuario_id, producto_id, rating, comentario, creado_at) VALUES (:usuario_id, :producto_id, :rating, :comentario, NOW())"
        );

        return $stmt->execute([
            'usuario_id' => $usuarioId,
            'producto_id' => $productoId,
            'rating' => min(max($rating, 1), 5),
            'comentario' => trim($comentario),
        ]);
    }

    public function getByProduct(int $productoId): array
    {
        $stmt = $this->db->prepare(
            "SELECT r.*, u.nombre as usuario_nombre FROM reviews r JOIN usuarios u ON r.usuario_id = u.id WHERE producto_id = :producto_id ORDER BY r.creado_at DESC"
        );
        $stmt->execute(['producto_id' => $productoId]);
        return $stmt->fetchAll();
    }

    public function getByUser(int $usuarioId): array
    {
        $stmt = $this->db->prepare(
            "SELECT r.*, p.nombre as producto_nombre FROM reviews r JOIN productos p ON r.producto_id = p.id WHERE usuario_id = :usuario_id ORDER BY r.creado_at DESC"
        );
        $stmt->execute(['usuario_id' => $usuarioId]);
        return $stmt->fetchAll();
    }

    public function getAverageRating(int $productoId): float
    {
        $stmt = $this->db->prepare("SELECT AVG(rating) as average FROM reviews WHERE producto_id = :producto_id");
        $stmt->execute(['producto_id' => $productoId]);
        $result = $stmt->fetch();
        return $result && $result['average'] ? (float)$result['average'] : 0.0;
    }

    public function getCountByProduct(int $productoId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM reviews WHERE producto_id = :producto_id");
        $stmt->execute(['producto_id' => $productoId]);
        $result = $stmt->fetch();
        return (int)($result['count'] ?? 0);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM reviews WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT r.*, p.nombre as producto_nombre, u.nombre as usuario_nombre FROM reviews r JOIN productos p ON r.producto_id = p.id JOIN usuarios u ON r.usuario_id = u.id ORDER BY r.creado_at DESC");
        return $stmt->fetchAll();
    }
}
