<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/Cart.php';

$cart = new Cart($pdo);
$items = $cart->getItems();
$total = $cart->getTotal();
$count = $cart->getCount();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito - Baristas</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        .cart-container { max-width: 100rem; margin: 0 auto; padding: 2rem; }
        .cart-empty { text-align: center; padding: 4rem 0; }
        .cart-empty i { font-size: 5rem; color: #ccc; margin-bottom: 1rem; }
        .cart-empty p { font-size: 1.6rem; color: #999; margin-bottom: 2rem; }
        .cart-content { display: grid; grid-template-columns: 2fr 1fr; gap: 3rem; }
        .cart-items { background: #fff; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .cart-item { display: grid; grid-template-columns: 100px 1fr 100px 100px 50px; gap: 1.5rem; align-items: center; padding: 1.5rem; border-bottom: 1px solid #eee; }
        .cart-item:last-child { border-bottom: none; }
        .item-img img { width: 100%; height: 100px; object-fit: cover; border-radius: 0.5rem; }
        .item-info h3 { font-size: 1.4rem; margin-bottom: 0.5rem; }
        .item-info p { color: #999; font-size: 1.2rem; }
        .item-qty input { width: 60px; padding: 0.5rem; font-size: 1.2rem; text-align: center; }
        .item-price { font-size: 1.6rem; font-weight: bold; }
        .item-remove { background: #e74c3c; color: #fff; border: none; padding: 0.5rem; cursor: pointer; border-radius: 0.3rem; }
        .cart-summary { background: #fff; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); height: fit-content; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 1rem; font-size: 1.4rem; }
        .summary-total { font-size: 1.8rem; font-weight: bold; color: var(--primary-color); border-top: 1px solid #eee; padding-top: 1rem; display: flex; justify-content: space-between; }
        .btn-checkout { width: 100%; padding: 1.2rem; background: var(--primary-color); color: #fff; border: none; border-radius: 0.5rem; font-size: 1.4rem; cursor: pointer; margin-top: 2rem; }
        .btn-checkout:hover { background: #b8935f; }
        .continue-btn { display: block; text-align: center; margin-top: 1rem; color: var(--primary-color); text-decoration: none; }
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
            <?php if (isset($_SESSION['user'])): ?>
                <span style="margin-right: 2rem;">👤 <?= htmlspecialchars($_SESSION['user']['nombre']) ?></span>
                <a href="?action=logout" style="color: #000;">Cerrar sesión</a>
            <?php else: ?>
                <a href="login.php" style="margin-right: 2rem;">Iniciar sesión</a>
                <a href="register.php">Registrase</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="cart-container">
    <h1 style="margin-bottom: 2rem;">Mi Carrito (<?= $count ?> items)</h1>

    <?php if ($cart->isEmpty()): ?>
        <div class="cart-empty">
            <i class="fa-solid fa-shopping-cart"></i>
            <p>Tu carrito está vacío</p>
            <a href="index.php" class="continue-btn" style="font-size: 1.5rem;">Continuar comprando</a>
        </div>
    <?php else: ?>
        <div class="cart-content">
            <div class="cart-items">
                <?php foreach ($items as $item): ?>
                    <div class="cart-item">
                        <div class="item-img">
                            <img src="<?= htmlspecialchars($item['imagen'] ?: 'img/cafe-irish.jpg') ?>" alt="<?= htmlspecialchars($item['nombre']) ?>">
                        </div>
                        <div class="item-info">
                            <h3><?= htmlspecialchars($item['nombre']) ?></h3>
                            <p>$<?= number_format($item['precio'], 2) ?></p>
                        </div>
                        <div class="item-qty">
                            <input type="number" min="1" value="<?= $item['cantidad'] ?>" data-product="<?= $item['producto_id'] ?>" onchange="updateCart(this)">
                        </div>
                        <div class="item-price">
                            $<?= number_format($item['subtotal'], 2) ?>
                        </div>
                        <button class="item-remove" onclick="removeFromCart(<?= $item['producto_id'] ?>)">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>$<?= number_format($total, 2) ?></span>
                </div>
                <div class="summary-row">
                    <span>Envío:</span>
                    <span>$0.00</span>
                </div>
                <div class="summary-total">
                    <span>Total:</span>
                    <span>$<?= number_format($total, 2) ?></span>
                </div>
                <?php if (!isset($_SESSION['user'])): ?>
                    <p style="background: #fff3cd; padding: 1rem; border-radius: 0.5rem; margin-top: 1rem; font-size: 1.2rem;">
                        <a href="login.php" style="color: var(--primary-color); font-weight: 600;">Inicia sesión</a> para completar tu compra
                    </p>
                <?php else: ?>
                    <a href="checkout.php" class="btn-checkout">Proceder al pago</a>
                <?php endif; ?>
                <a href="index.php" class="continue-btn">Continuar comprando</a>
            </div>
        </div>
    <?php endif; ?>
</main>

<script>
function removeFromCart(productId) {
    if (!confirm('¿Eliminar este producto?')) return;

    const formData = new FormData();
    formData.append('product_id', productId);

    fetch('api_cart.php?action=remove', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(e => alert('Error: ' + e.message));
}

function updateCart(input) {
    const productId = input.dataset.product;
    const quantity = parseInt(input.value);

    if (quantity <= 0) {
        removeFromCart(productId);
        return;
    }

    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    fetch('api_cart.php?action=update', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(e => alert('Error: ' + e.message));
}
</script>
</body>
</html>
