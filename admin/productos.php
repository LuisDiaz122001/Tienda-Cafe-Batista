<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Product.php';
require_once __DIR__ . '/../app/Auth.php';

Auth::requireAdmin();

$productModel = new Product($pdo);

if (isset($_GET['delete'])) {
    $productModel->delete((int)$_GET['delete']);
    header('Location: productos.php');
    exit;
}

$productos = $productModel->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Productos</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-actions { margin-bottom: 2rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.8rem; border: 1px solid #ddd; text-align: left; }
        th { background: #f3f3f3; }
        .btn-add, .btn-edit, .btn-delete { padding: 0.5rem 1rem; border: none; border-radius: 0.5rem; color: #fff; text-decoration: none; }
        .btn-add { background: var(--primary-color); }
        .btn-edit { background: #4caf50; }
        .btn-delete { background: #e74c3c; }
    </style>
</head>
<body>
<header class="container-hero">
    <div class="container hero">
        <div class="container-logo"><h1 class="logo">Admin - Productos</h1></div>
        <div>
            <a href="dashboard.php">Dashboard</a> |
            <a href="../index.php">Tienda</a> |
            <a href="../index.php?action=logout">Cerrar sesión</a>
        </div>
    </div>
</header>
<main class="container" style="padding: 2rem 0;">
    <nav style="display: flex; gap: 1rem; margin-bottom: 2rem;">
        <a href="dashboard.php" style="padding: 0.8rem 1.5rem; background: var(--primary-color); color: #fff; text-decoration: none; border-radius: 0.5rem;">Dashboard</a>
        <a href="productos.php" style="padding: 0.8rem 1.5rem; background: var(--primary-color); color: #fff; text-decoration: none; border-radius: 0.5rem;">Productos</a>
        <a href="pedidos.php" style="padding: 0.8rem 1.5rem; background: var(--primary-color); color: #fff; text-decoration: none; border-radius: 0.5rem;">Pedidos</a>
    </nav>
    <div class="admin-actions">
        <a class="btn-add" href="producto_form.php">Agregar producto</a>
    </div>
    <table>
        <thead>
            <tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Categoría</th><th>Acciones</th></tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $prod): ?>
                <tr>
                    <td><?= $prod['id'] ?></td>
                    <td><?= htmlspecialchars($prod['nombre']) ?></td>
                    <td>$<?= number_format((float)$prod['precio'],2) ?></td>
                    <td><?= (int)$prod['stock'] ?></td>
                    <td><?= $prod['categoria_id'] ? (int)$prod['categoria_id'] : 'General' ?></td>
                    <td>
                        <a class="btn-edit" href="producto_form.php?id=<?= $prod['id'] ?>">Editar</a>
                        <a class="btn-delete" href="productos.php?delete=<?= $prod['id'] ?>" onclick="return confirm('Eliminar producto?');">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
