<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/Order.php';
require_once __DIR__ . '/../app/Product.php';

Auth::requireAdmin();

$orderModel = new Order($pdo);
$productModel = new Product($pdo);

$sales = $orderModel->getTotalSales();
$topProducts = $orderModel->getTopProducts(5);
$salesByMonth = $orderModel->getSalesByMonth();
$recentOrders = $orderModel->getAll();
$recentOrders = array_slice($recentOrders, 0, 5);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Baristas</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        body { background: #f5f5f5; }
        .dashboard { padding: 2rem; }
        .metrics { display: grid; grid-template-columns: repeat(auto-fit, minmax(25rem, 1fr)); gap: 2rem; margin-bottom: 3rem; }
        .metric-card { background: #fff; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; }
        .metric-card h3 { font-size: 1.4rem; color: #666; margin-bottom: 0.5rem; }
        .metric-value { font-size: 2.5rem; font-weight: bold; color: var(--primary-color); }
        .metric-unit { font-size: 1.2rem; color: #999; }
        .section { background: #fff; padding: 2rem; border-radius: 1rem; margin-bottom: 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .section h2 { margin-bottom: 1.5rem; color: #333; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #eee; font-size: 1.3rem; }
        th { background: #f9f5f0; font-weight: 600; }
        .btn { padding: 0.7rem 1.5rem; border: none; border-radius: 0.5rem; text-decoration: none; color: #fff; cursor: pointer; background: var(--primary-color); }
        .btn:hover { background: #b8935f; }
        .nav-menu { display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .nav-menu a { padding: 0.8rem 1.5rem; background: var(--primary-color); color: #fff; text-decoration: none; border-radius: 0.5rem; }
        .nav-menu a:hover { background: #b8935f; }
        .status-badge { display: inline-block; padding: 0.4rem 0.8rem; border-radius: 0.3rem; font-size: 1.2rem; }
        .status-pagado { background: #d4edda; color: #155724; }
        .status-pendiente { background: #fff3cd; color: #856404; }
        .status-enviado { background: #d1ecf1; color: #0c5460; }
        .status-cancelado { background: #f8d7da; color: #721c24; }
        header { background: #fff; padding: 1rem; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>
<header>
    <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
        <h1 class="logo" style="margin: 0;">Admin Dashboard</h1>
        <div>
            <span style="margin-right: 2rem;">👤 <?= htmlspecialchars($_SESSION['user']['nombre']) ?></span>
            <a href="../index.php">Tienda</a> |
            <a href="../index.php?action=logout">Cerrar sesión</a>
        </div>
    </div>
</header>

<div class="container dashboard">
    <nav class="nav-menu">
        <a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
        <a href="productos.php"><i class="fa-solid fa-box"></i> Productos</a>
        <a href="pedidos.php"><i class="fa-solid fa-shopping-cart"></i> Pedidos</a>
    </nav>

    <div class="metrics">
        <div class="metric-card">
            <h3>Total de Ventas</h3>
            <div class="metric-value">$<?= number_format((float)$sales['total'], 2) ?></div>
            <div class="metric-unit">pendidos completados</div>
        </div>
        <div class="metric-card">
            <h3>Pedidos</h3>
            <div class="metric-value"><?= (int)$sales['count'] ?></div>
            <div class="metric-unit">totales</div>
        </div>
        <div class="metric-card">
            <h3>Productos</h3>
            <div class="metric-value"><?php
                $stmt = $pdo->query("SELECT COUNT(id) as count FROM productos");
                $prod = $stmt->fetch();
                echo (int)$prod['count'];
            ?></div>
            <div class="metric-unit">en catálogo</div>
        </div>
        <div class="metric-card">
            <h3>Clientes</h3>
            <div class="metric-value"><?php
                $stmt = $pdo->query("SELECT COUNT(id) as count FROM usuarios WHERE rol = 'cliente'");
                $cli = $stmt->fetch();
                echo (int)$cli['count'];
            ?></div>
            <div class="metric-unit">registrados</div>
        </div>
    </div>

    <div class="section">
        <h2>Productos más vendidos</h2>
        <table>
            <thead>
                <tr><th>Producto</th><th>Ventas</th><th>Cantidad</th></tr>
            </thead>
            <tbody>
                <?php foreach ($topProducts as $tp): ?>
                    <tr>
                        <td><?= htmlspecialchars($tp['nombre']) ?></td>
                        <td><?= (int)$tp['ventas'] ?></td>
                        <td><?= (int)$tp['cantidad_total'] ?> unidades</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Ingresos por mes</h2>
        <table>
            <thead>
                <tr><th>Mes</th><th>Ingresos</th><th>Órdenes</th></tr>
            </thead>
            <tbody>
                <?php foreach ($salesByMonth as $sbm): ?>
                    <tr>
                        <td><?= htmlspecialchars($sbm['mes']) ?></td>
                        <td>$<?= number_format((float)$sbm['total'], 2) ?></td>
                        <td><?= (int)$sbm['ordenes'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Pedidos recientes</h2>
        <table>
            <thead>
                <tr><th>ID</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Fecha</th><th>Acción</th></tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $order): ?>
                    <tr>
                        <td>#<?= (int)$order['id'] ?></td>
                        <td><?= htmlspecialchars($order['nombre']) ?></td>
                        <td>$<?= number_format((float)$order['total'], 2) ?></td>
                        <td><span class="status-badge status-<?= $order['estado'] ?>"><?= htmlspecialchars($order['estado']) ?></span></td>
                        <td><?= date('d/m/Y', strtotime($order['creado_at'])) ?></td>
                        <td><a href="pedido_detalle.php?id=<?= (int)$order['id'] ?>" class="btn">Ver</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
