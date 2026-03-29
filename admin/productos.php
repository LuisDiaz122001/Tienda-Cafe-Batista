<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Product.php';
require_once __DIR__ . '/../app/Auth.php';

Auth::requireAdmin();

$pageTitle = 'Productos';
$breadcrumbs = ['Dashboard' => 'dashboard.php', 'Productos' => ''];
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body class="admin-page">
<?php include __DIR__ . '/_header.php'; ?>
<main class="container container-page">
    <div class="admin-actions">
        <a class="btn-add" href="producto_form.php">
            <i class="fa-solid fa-plus"></i> Agregar producto
        </a>
        <a class="btn-add" href="categoria_form.php" style="background:#4a90e2;">
            <i class="fa-solid fa-folder-plus"></i> Agregar categoría
        </a>
    </div>
    <div class="table-section">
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
