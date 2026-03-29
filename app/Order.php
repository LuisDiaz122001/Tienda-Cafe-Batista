<?php
// app/Order.php
class Order
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("
            SELECT p.id, p.total, p.estado, p.creado_at, u.nombre, u.email 
            FROM pedidos p 
            JOIN usuarios u ON p.usuario_id = u.id 
            ORDER BY p.creado_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT p.id, p.usuario_id, p.total, p.estado, p.creado_at, u.nombre, u.email 
            FROM pedidos p 
            JOIN usuarios u ON p.usuario_id = u.id 
            WHERE p.id = :id
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getDetails(int $orderId): array
    {
        $stmt = $this->db->prepare("
            SELECT dp.cantidad, dp.precio_unitario, pr.nombre 
            FROM detalle_pedidos dp 
            JOIN productos pr ON dp.producto_id = pr.id 
            WHERE dp.pedido_id = :id
        ");
        $stmt->execute(['id' => $orderId]);
        return $stmt->fetchAll();
    }

    public function create(int $userId, float $total, array $items): bool
    {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("INSERT INTO pedidos (usuario_id, total, estado, creado_at) VALUES (:user, :total, 'pagado', NOW())");
            $stmt->execute(['user' => $userId, 'total' => $total]);
            $orderId = $this->db->lastInsertId();

            $stmtDetail = $this->db->prepare("INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario) VALUES (:order, :product, :qty, :price)");
            
            foreach ($items as $item) {
                $stmtDetail->execute([
                    'order' => $orderId,
                    'product' => $item['producto_id'],
                    'qty' => $item['cantidad'],
                    'price' => $item['precio'],
                ]);
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function updateStatus(int $orderId, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE pedidos SET estado = :status WHERE id = :id");
        return $stmt->execute(['status' => $status, 'id' => $orderId]);
    }

    public function getTotalSales(): array
    {
        $stmt = $this->db->query("SELECT COALESCE(SUM(total), 0) as total, COUNT(id) as count FROM pedidos WHERE estado = 'pagado'");
        return $stmt->fetch();
    }

    public function getTopProducts(int $limit = 5): array
    {
        $stmt = $this->db->query("
            SELECT pr.id, pr.nombre, COUNT(dp.id) as ventas, SUM(dp.cantidad) as cantidad_total
            FROM detalle_pedidos dp
            JOIN productos pr ON dp.producto_id = pr.id
            GROUP BY pr.id
            ORDER BY cantidad_total DESC
            LIMIT " . (int)$limit
        );
        return $stmt->fetchAll();
    }

    public function getSalesByMonth(): array
    {
        $stmt = $this->db->query("
            SELECT DATE_FORMAT(creado_at, '%Y-%m') as mes, COALESCE(SUM(total), 0) as total, COUNT(id) as ordenes
            FROM pedidos
            WHERE estado = 'pagado'
            GROUP BY DATE_FORMAT(creado_at, '%Y-%m')
            ORDER BY mes DESC
            LIMIT 12
        ");
        return $stmt->fetchAll();
    }
}
