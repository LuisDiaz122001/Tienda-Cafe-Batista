<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/Cart.php';
require_once __DIR__ . '/app/Order.php';

// Verificar que el usuario esté logueado
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$cart = new Cart($pdo);
$orderModel = new Order($pdo);

// Si el carrito está vacío, redirigir
if ($cart->isEmpty()) {
    header('Location: cart.php');
    exit;
}

$items = $cart->getItems();
$total = $cart->getTotal();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Preparar items para la orden
    $orderItems = [];
    foreach ($items as $item) {
        $orderItems[] = [
            'producto_id' => $item['producto_id'],
            'cantidad' => $item['cantidad'],
            'precio' => $item['precio'],
        ];
    }

    // Crear la orden
    $created = $orderModel->create(
        $_SESSION['user']['id'],
        $total,
        $orderItems
    );

    if ($created) {
        $cart->clear();
        header('Location: pedido_confirmacion.php');
        exit;
    } else {
        $message = 'Error al procesar la compra. Intenta nuevamente.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Baristas</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        .checkout-container { max-width: 100rem; margin: 0 auto; padding: 2rem; display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; }
        .checkout-form { background: #fff; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .checkout-form h2 { margin-bottom: 1.5rem; font-size: 1.8rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 1.2rem; }
        .form-group input, .form-group select { width: 100%; padding: 0.8rem; font-size: 1.2rem; border: 1px solid #ddd; border-radius: 0.5rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .error { color: #d32f2f; background: #ffebee; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; }
        .order-summary { background: #fff; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); height: fit-content; }
        .order-summary h3 { margin-bottom: 1.5rem; font-size: 1.6rem; }
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 1rem; font-size: 1.2rem; border-bottom: 1px solid #eee; padding-bottom: 1rem; }
        .summary-item:last-child { border: none; }
        .summary-total { font-size: 1.8rem; font-weight: bold; color: var(--primary-color); margin-top: 1rem; display: flex; justify-content: space-between; }
        .btn-pay { width: 100%; padding: 1.2rem; background: var(--primary-color); color: #fff; border: none; border-radius: 0.5rem; font-size: 1.4rem; cursor: pointer; margin-top: 2rem; }
        .btn-pay:hover { background: #b8935f; }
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

<main class="checkout-container">
    <div class="checkout-form">
        <h2>Información de envío y pago</h2>
        
        <?php if ($message): ?>
            <div class="error"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Nombre completo *</label>
                    <input type="text" value="<?= htmlspecialchars($_SESSION['user']['nombre']) ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" value="<?= htmlspecialchars($_SESSION['user']['email']) ?>" readonly>
                </div>
            </div>

            <div class="form-group">
                <label>Dirección *</label>
                <input type="text" name="address" placeholder="Calle, número, apartamento" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Ciudad *</label>
                    <input type="text" name="city" placeholder="Ciudad" required>
                </div>
                <div class="form-group">
                    <label>Código postal *</label>
                    <input type="text" name="zip" placeholder="Código postal" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>País *</label>
                    <input type="text" name="country" placeholder="País" required>
                </div>
                <div class="form-group">
                    <label>Teléfono *</label>
                    <input type="tel" name="phone" placeholder="Teléfono" required>
                </div>
            </div>

            <hr style="margin: 2rem 0; border: none; border-top: 1px solid #eee;">
            <h2>Método de pago</h2>

            <div class="form-group">
                <label>Método de pago *</label>
                <select name="payment_method" required>
                    <option value="">-- Seleccionar --</option>
                    <option value="tarjeta">Tarjeta de crédito</option>
                    <option value="transferencia">Transferencia bancaria</option>
                    <option value="efectivo">Contra-entrega</option>
                </select>
            </div>

            <button type="submit" class="btn-pay">
                <i class="fa-solid fa-lock"></i> Completar compra
            </button>
        </form>

        <p style="margin-top: 2rem; color: #999; font-size: 1.2rem;">
            <i class="fa-solid fa-shield"></i> Tu información está protegida. No compartimos tus datos con terceros.
        </p>
    </div>

    <div class="order-summary">
        <h3>Resumen del pedido</h3>
        
        <?php foreach ($items as $item): ?>
            <div class="summary-item">
                <span><?= htmlspecialchars($item['nombre']) ?> x <?= $item['cantidad'] ?></span>
                <span>$<?= number_format($item['subtotal'], 2) ?></span>
            </div>
        <?php endforeach; ?>

        <div class="summary-total">
            <span>Total a pagar:</span>
            <span>$<?= number_format($total, 2) ?></span>
        </div>

        <p style="margin-top: 1.5rem; color: #999; font-size: 1.2rem;">
            <i class="fa-solid fa-info-circle"></i> Envío gratis en compras mayores a $150.00
        </p>
    </div>
</main>
</body>
</html>
