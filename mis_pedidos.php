<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/Order.php';

// Verificar que el usuario esté logueado
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user']['id'];
$orderModel = new Order($pdo);

// Obtener pedidos del usuario
$stmt = $pdo->prepare("
    SELECT id, total, estado, creado_at 
    FROM pedidos 
    WHERE usuario_id = :user 
    ORDER BY creado_at DESC
");
$stmt->execute(['user' => $userId]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis pedidos - Baristas</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        .container-page { max-width: 100rem; margin: 0 auto; padding: 2rem; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .page-header h1 { font-size: 2.5rem; }
        .orders-section { background: #fff; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1.2rem; text-align: left; border-bottom: 1px solid #eee; font-size: 1.3rem; }
        th { background: #f9f5f0; font-weight: 600; }
        .status-badge { display: inline-block; padding: 0.5rem 1rem; border-radius: 0.3rem; font-size: 1rem; }
        .status-pagado { background: #d4edda; color: #155724; }
        .status-pendiente { background: #fff3cd; color: #856404; }
        .status-enviado { background: #d1ecf1; color: #0c5460; }
        .status-cancelado { background: #f8d7da; color: #721c24; }
        .btn { padding: 0.6rem 1rem; background: var(--primary-color); color: #fff; border: none; border-radius: 0.3rem; text-decoration: none; cursor: pointer; font-size: 1.2rem; }
        .btn:hover { background: #b8935f; }
        .empty { text-align: center; padding: 3rem; color: #999; }
        .empty p { font-size: 1.5rem; margin-bottom: 2rem; }
        .empty a { color: var(--primary-color); text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
<header class="container-hero">
    <div class="container hero">
        <div class="container-logo">
            <i class="fa-solid fa-mug-hot"></i>
            <h1 class="logo"><a href="index.php">Baristas</a></h1>
        </div>
        <div>
            <span style="margin-right: 2rem;">👤 <?= htmlspecialchars($_SESSION['user']['nombre']) ?></span>
            <a href="?action=logout" style="color: #000;">Cerrar sesión</a>
        </div>
    </div>
</header>

<main class="container-page">
    <div class="page-header">
        <h1>Mis Pedidos</h1>
        <a href="index.php" style="color: var(--primary-color); text-decoration: none;">Volver a tienda</a>
    </div>

    <div class="orders-section">
        <?php if (empty($orders)): ?>
            <div class="empty">
                <p>Aún no has realizado compras</p>
                <a href="index.php">Descubre nuestro catálogo</a>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Pedido</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= (int)$order['id'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($order['creado_at'])) ?></td>
                            <td>$<?= number_format((float)$order['total'], 2) ?></td>
                            <td><span class="status-badge status-<?= $order['estado'] ?>"><?= htmlspecialchars($order['estado']) ?></span></td>
                            <td><button class="btn" onclick="verDetalles(<?= (int)$order['id'] ?>)">Ver detalle</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</main>

<script>
function verDetalles(orderId) {
    // En una versión futura, mostrar modal con detalles del pedido
    alert('Detalles del pedido #' + orderId);
}
</script>
</body>
</html>
