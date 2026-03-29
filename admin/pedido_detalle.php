<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/Order.php';

Auth::requireAdmin();

$orderModel = new Order($pdo);
$orderId = (int)($_GET['id'] ?? 0);
$order = $orderModel->getById($orderId);

if (!$order) {
    header('Location: pedidos.php');
    exit;
}

$details = $orderModel->getDetails($orderId);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $status = trim($_POST['status']);
    $orderModel->updateStatus($orderId, $status);
    header('Location: pedido_detalle.php?id=' . $orderId);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Pedido #<?= $orderId ?> - Baristas</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { background: #f5f5f5; }
        .container-page { padding: 2rem; }
        header { background: #fff; padding: 1rem; border-bottom: 1px solid #eee; margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; }
        .section { background: #fff; padding: 2rem; border-radius: 1rem; margin-bottom: 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .section h2 { margin-bottom: 1.5rem; color: #333; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f9f5f0; font-weight: 600; }
        .info-group { margin-bottom: 1.5rem; }
        .info-label { font-weight: 600; color: #666; font-size: 1.2rem; }
        .info-value { color: #333; font-size: 1.4rem; margin-top: 0.3rem; }
        .status-badge { display: inline-block; padding: 0.6rem 1rem; border-radius: 0.3rem; font-size: 1.3rem; font-weight: 600; }
        .status-pagado { background: #d4edda; color: #155724; }
        .status-pendiente { background: #fff3cd; color: #856404; }
        .status-enviado { background: #d1ecf1; color: #0c5460; }
        .status-cancelado { background: #f8d7da; color: #721c24; }
        .total-amount { font-size: 2rem; font-weight: bold; color: var(--primary-color); }
        .form-group { display: flex; gap: 1rem; align-items: center; }
        select { padding: 0.8rem; font-size: 1.3rem; border: 1px solid #ddd; border-radius: 0.5rem; }
        button { padding: 0.8rem 2rem; background: var(--primary-color); color: #fff; border: none; border-radius: 0.5rem; cursor: pointer; font-size: 1.3rem; }
        a { color: var(--primary-color); text-decoration: none; }
    </style>
</head>
<body>
<header class="container">
    <h1 style="margin: 0;">Pedido #<?= $orderId ?></h1>
    <div>
        <a href="pedidos.php">Volver a pedidos</a> |
        <a href="../index.php?action=logout">Cerrar sesión</a>
    </div>
</header>

<main class="container container-page">
    <div class="section">
        <h2>Información del Pedido</h2>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div>
                <div class="info-group">
                    <div class="info-label">Cliente</div>
                    <div class="info-value"><?= htmlspecialchars($order['nombre']) ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?= htmlspecialchars($order['email']) ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Fecha</div>
                    <div class="info-value"><?= date('d/m/Y H:i', strtotime($order['creado_at'])) ?></div>
                </div>
            </div>
            <div>
                <div class="info-group">
                    <div class="info-label">Total</div>
                    <div class="total-amount">$<?= number_format((float)$order['total'], 2) ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Estado</div>
                    <div class="status-badge status-<?= $order['estado'] ?>"><?= htmlspecialchars($order['estado']) ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <h2>Actualizar Estado</h2>
        <form method="POST" class="form-group">
            <select name="status" required>
                <option value="pendiente" <?= $order['estado'] === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                <option value="pagado" <?= $order['estado'] === 'pagado' ? 'selected' : '' ?>>Pagado</option>
                <option value="enviado" <?= $order['estado'] === 'enviado' ? 'selected' : '' ?>>Enviado</option>
                <option value="cancelado" <?= $order['estado'] === 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
            </select>
            <button type="submit">Actualizar</button>
        </form>
    </div>

    <div class="section">
        <h2>Items del Pedido</h2>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($details as $detail): ?>
                    <tr>
                        <td><?= htmlspecialchars($detail['nombre']) ?></td>
                        <td><?= (int)$detail['cantidad'] ?></td>
                        <td>$<?= number_format((float)$detail['precio_unitario'], 2) ?></td>
                        <td>$<?= number_format((float)$detail['precio_unitario'] * (int)$detail['cantidad'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
