<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/Auth.php';
require_once __DIR__ . '/app/Cart.php';
require_once __DIR__ . '/app/Order.php';
require_once __DIR__ . '/app/Product.php';

if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['user']);
    session_destroy();
    header('Location: index.php');
    exit;
}

$authModel = new Auth($pdo);
$cart = new Cart($pdo);
$orderModel = new Order($pdo);
$productModel = new Product($pdo);
$userId = (int)$_SESSION['user']['id'];
$user = $authModel->getById($userId);

// Mini-dashboard admin
$totalVentas = $orderModel->getTotalSales()['total'] ?? 0;
$totalPedidos = (int) $orderModel->getTotalSales()['count'] ?? 0;
$productosStockBajo = 10;
$lowStockProducts = $pdo->prepare("SELECT COUNT(*) as count FROM productos WHERE stock <= :stock");
$lowStockProducts->execute(['stock' => $productosStockBajo]);
$lowStock = (int) $lowStockProducts->fetchColumn();

if (!$user) {
    header('Location: login.php');
    exit;
}

$errors = [];
$success = null;
$passSuccess = null;
$passError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $telefono = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $ciudad = trim($_POST['ciudad'] ?? '');
    $pais = trim($_POST['pais'] ?? '');

    if (empty($nombre) || !$email) {
        $errors[] = 'Nombre y email son obligatorios.';
    }

    if (empty($errors)) {
        if ($authModel->updateProfile($userId, $nombre, $email, $telefono ?: null, $direccion ?: null, $ciudad ?: null, $pais ?: null)) {
            $success = 'Perfil actualizado correctamente.';
            $_SESSION['user']['nombre'] = $nombre;
            $_SESSION['user']['email'] = $email;
            $user = $authModel->getById($userId);
        } else {
            $errors[] = 'No se pudo actualizar el perfil. Intenta otra vez.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $currentPassword = trim($_POST['current_password'] ?? '');
    $newPassword = trim($_POST['new_password'] ?? '');
    $confirmPassword = trim($_POST['confirm_password'] ?? '');

    if (!$currentPassword || !$newPassword || !$confirmPassword) {
        $passError = 'Completa los campos de contraseña.';
    } elseif ($newPassword !== $confirmPassword) {
        $passError = 'Las nuevas contraseñas no coinciden.';
    } elseif (strlen($newPassword) < 8) {
        $passError = 'La contraseña debe tener al menos 8 caracteres.';
    } else {
        if ($authModel->changePassword($userId, $currentPassword, $newPassword)) {
            $passSuccess = 'Contraseña actualizada.';
        } else {
            $passError = 'Contraseña actual incorrecta.';
        }
    }
}

$cartCount = $cart->getCount();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mi Perfil - Baristas</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<header>
    <div class="container-hero">
        <div class="container hero">
            <div class="container-logo"><h1 class="logo"><a href="index.php">Baristas</a></h1></div>
            <div class="container-user">
                <div class="user-profile"><i class="fa-solid fa-circle-user" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                    <div>
                        <div>Hola, <strong><?= htmlspecialchars($user['nombre']) ?></strong></div>
                        <a href="mis_pedidos.php" style="color: var(--primary-color); text-decoration:none;">Mis pedidos</a></div>
                </div>
                <?php if (isset($_SESSION['user']['rol']) && $_SESSION['user']['rol'] === 'admin'): ?>
                    <a href="admin/dashboard.php" class="btn" style="background: #455a64; margin-left: 1rem;">Panel de Control</a>
                <?php endif; ?>
                <a href="?action=logout" class="logout-btn"><i class="fa-solid fa-sign-out-alt"></i> Salir</a>
                <a href="cart.php" class="cart-icon-btn"><i class="fa-solid fa-shopping-cart"></i><span class="cart-badge"><?= $cartCount ?></span></a>
            </div>
        </div>
    </div>
</header>
<main class="main-content" style="padding: 3rem 0;">
    <div class="container container-page">
        <div class="admin-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem; gap:1rem; flex-wrap:wrap;">
            <div>
                <h1>Mi Perfil</h1>
                <p style="color:#666; margin-top:0.5rem;">Administra tu información personal y seguridad</p>
            </div>
            <div style="display:flex; gap:1rem; align-items:center;">
                <?php if (isset($_SESSION['user']['rol']) && $_SESSION['user']['rol'] === 'admin'): ?>
                    <a href="admin/dashboard.php" class="btn btn-primary">Ir al Panel Admin</a>
                <?php endif; ?>
                <a href="index.php" class="btn btn-primary">Volver a tienda</a>
            </div>
        </div>

        <?php if (isset($_SESSION['user']['rol']) && $_SESSION['user']['rol'] === 'admin'): ?>
            <section class="profile-card" style="margin-bottom:2rem;">
                <h2>Resumen rápido del negocio</h2>
                <div style="display:flex; gap:1rem; flex-wrap:wrap; margin-top:1rem;">
                    <div style="background:#fff; border:1px solid #e6e6e6; border-radius:0.8rem; padding:1rem; min-width:16rem;">
                        <p style="margin:0; font-size:1.2rem; color:#888;">Total de ventas</p>
                        <strong style="font-size:1.8rem; color:var(--primary-color);">$<?= number_format((float)$totalVentas,2) ?></strong>
                    </div>
                    <div style="background:#fff; border:1px solid #e6e6e6; border-radius:0.8rem; padding:1rem; min-width:16rem;">
                        <p style="margin:0; font-size:1.2rem; color:#888;">Total de pedidos</p>
                        <strong style="font-size:1.8rem; color:#333;"><?= $totalPedidos ?></strong>
                    </div>
                    <div style="background:#fff; border:1px solid #e6e6e6; border-radius:0.8rem; padding:1rem; min-width:16rem;">
                        <p style="margin:0; font-size:1.2rem; color:#888;">Productos con stock ≤ <?= $productosStockBajo ?></p>
                        <strong style="font-size:1.8rem; color:#e67e22;"><?= $lowStock ?></strong>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="alert-error"><ul><?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <?php if ($success): ?><div class="alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

        <section class="profile-card">
            <div class="profile-actions">
                <h2>Actualizar información</h2>
            </div>
            <form method="POST">
                <input type="text" name="nombre" value="<?= htmlspecialchars($user['nombre']) ?>" placeholder="Nombre" required />
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" placeholder="Email" required />
                <input type="tel" name="telefono" value="<?= htmlspecialchars($user['telefono'] ?? '') ?>" placeholder="Teléfono" />
                <input type="text" name="direccion" value="<?= htmlspecialchars($user['direccion'] ?? '') ?>" placeholder="Dirección" />
                <input type="text" name="ciudad" value="<?= htmlspecialchars($user['ciudad'] ?? '') ?>" placeholder="Ciudad" />
                <input type="text" name="pais" value="<?= htmlspecialchars($user['pais'] ?? '') ?>" placeholder="País" />
                <button type="submit" name="update_profile" class="btn-submit">Guardar cambios</button>
            </form>
        </section>

        <section class="profile-card">
            <div class="profile-actions">
                <h2>Cambiar contraseña</h2>
            </div>
            <?php if ($passError): ?><div class="alert-error"><?= htmlspecialchars($passError) ?></div><?php endif; ?>
            <?php if ($passSuccess): ?><div class="alert-success"><?= htmlspecialchars($passSuccess) ?></div><?php endif; ?>
            <form method="POST">
                <input type="password" name="current_password" placeholder="Contraseña actual" required />
                <input type="password" name="new_password" placeholder="Contraseña nueva" required />
                <input type="password" name="confirm_password" placeholder="Confirmar nueva contraseña" required />
                <button type="submit" name="change_password" class="btn-submit">Cambiar contraseña</button>
            </form>
        </section>
    </div>
</main>
</body>
</html>