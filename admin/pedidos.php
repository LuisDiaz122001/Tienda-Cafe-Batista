<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/Order.php';

Auth::requireAdmin();

$orderModel = new Order($pdo);
$orders = $orderModel->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pedidos - Baristas</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        body { background: #f5f5f5; }
        .container-page { padding: 2rem; }
        header { background: #fff; padding: 1rem; border-bottom: 1px solid #eee; margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; }
        .page-title { font-size: 2.5rem; color: #333; }
        .nav-menu { display: flex; gap: 1rem; margin-bottom: 2rem; }
        .nav-menu a { padding: 0.8rem 1.5rem; background: var(--primary-color); color: #fff; text-decoration: none; border-radius: 0.5rem; }
        .table-section { background: #fff; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #eee; font-size: 1.3rem; }
        th { background: #f9f5f0; font-weight: 600; }
        .btn { padding: 0.7rem 1.5rem; border: none; border-radius: 0.5rem; text-decoration: none; color: #fff; cursor: pointer; background: var(--primary-color); }
        .status-badge { display: inline-block; padding: 0.4rem 0.8rem; border-radius: 0.3rem; font-size: 1.2rem; }
        .status-pagado { background: #d4edda; color: #155724; }
        .status-pendiente { background: #fff3cd; color: #856404; }
        .status-enviado { background: #d1ecf1; color: #0c5460; }
        .status-cancelado { background: #f8d7da; color: #721c24; }
        .empty { text-align: center; padding: 2rem; color: #999; }
    </style>
</head>
<body>
<header class="container">
    <h1 class="page-title">Gestión de Pedidos</h1>
    <div>
        <a href="dashboard.php">Dashboard</a> |
        <a href="../index.php?action=logout">Cerrar sesión</a>
    </div>
</header>

<main class="container container-page">
    <nav class="nav-menu">
        <a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
        <a href="productos.php"><i class="fa-solid fa-box"></i> Productos</a>
        <a href="pedidos.php"><i class="fa-solid fa-shopping-cart"></i> Pedidos</a>
    </nav>

    <div class="table-section">
        <?php if (empty($orders)): ?>
            <p class="empty">No hay pedidos aún.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Email</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= (int)$order['id'] ?></td>
                            <td><?= htmlspecialchars($order['nombre']) ?></td>
                            <td><?= htmlspecialchars($order['email']) ?></td>
                            <td>$<?= number_format((float)$order['total'], 2) ?></td>
                            <td><span class="status-badge status-<?= $order['estado'] ?>"><?= htmlspecialchars($order['estado']) ?></span></td>
                            <td><?= date('d/m/Y H:i', strtotime($order['creado_at'])) ?></td>
                            <td><a href="pedido_detalle.php?id=<?= (int)$order['id'] ?>" class="btn">Ver detalles</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
