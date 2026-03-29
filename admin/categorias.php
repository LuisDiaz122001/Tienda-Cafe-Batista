<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/Category.php';

Auth::requireAdmin();

$categoryModel = new Category($pdo);

if (isset($_GET['delete'])) {
    $categoryModel->delete((int)$_GET['delete']);
    header('Location: categorias.php');
    exit;
}

$categorias = $categoryModel->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Categorías</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        body { background: #f5f5f5; }
        .admin-header { background: #fff; padding: 1.5rem; border-bottom: 1px solid #eee; margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; }
        .page-title { font-size: 2.5rem; color: #333; margin: 0; }
        .nav-menu { display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .nav-menu a { padding: 0.8rem 1.5rem; background: var(--primary-color); color: #fff; text-decoration: none; border-radius: 0.5rem; transition: all 0.3s; }
        .nav-menu a:hover { background: #b8935f; }
        .container-page { padding: 0 2rem; }
        .admin-actions { margin-bottom: 2rem; }
        .btn-add { padding: 1rem 2rem; background: var(--primary-color); color: #fff; text-decoration: none; border-radius: 0.5rem; display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600; transition: all 0.3s; }
        .btn-add:hover { background: #b8935f; transform: translateY(-2px); }
        .table-section { background: #fff; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1.2rem; text-align: left; border-bottom: 1px solid #eee; font-size: 1.3rem; }
        th { background: #f9f5f0; font-weight: 600; }
        .btn-edit, .btn-delete { padding: 0.6rem 1.2rem; border: none; border-radius: 0.4rem; color: #fff; text-decoration: none; cursor: pointer; font-size: 1.2rem; transition: all 0.3s; }
        .btn-edit { background: #4caf50; }
        .btn-edit:hover { background: #45a049; }
        .btn-delete { background: #e74c3c; }
        .btn-delete:hover { background: #c0392b; }
        .badge { display: inline-block; padding: 0.4rem 0.8rem; background: #e8f5e9; color: #2e7d32; border-radius: 0.3rem; font-size: 1.1rem; font-weight: 600; }
        .empty { text-align: center; padding: 3rem; color: #999; }
        .empty i { font-size: 3rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="admin-header container">
    <h1 class="page-title">Gestión de Categorías</h1>
    <div>
        <a href="dashboard.php">Dashboard</a> |
        <a href="../index.php?action=logout">Cerrar sesión</a>
    </div>
</div>

<main class="container container-page">
    <nav class="nav-menu">
        <a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
        <a href="productos.php"><i class="fa-solid fa-box"></i> Productos</a>
        <a href="categorias.php"><i class="fa-solid fa-folder"></i> Categorías</a>
        <a href="pedidos.php"><i class="fa-solid fa-shopping-cart"></i> Pedidos</a>
    </nav>

    <div class="admin-actions">
        <a href="categoria_form.php" class="btn-add">
            <i class="fa-solid fa-plus"></i> Nueva categoría
        </a>
    </div>

    <div class="table-section">
        <?php if (empty($categorias)): ?>
            <div class="empty">
                <i class="fa-solid fa-inbox"></i>
                <p>No hay categorías aún</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Productos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categorias as $cat): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($cat['nombre']) ?></strong>
                            </td>
                            <td>
                                <span class="badge">
                                    <?= $categoryModel->getProductCount($cat['id']) ?> productos
                                </span>
                            </td>
                            <td>
                                <a href="categoria_form.php?id=<?= $cat['id'] ?>" class="btn-edit">
                                    <i class="fa-solid fa-pen"></i> Editar
                                </a>
                                <a href="categorias.php?delete=<?= $cat['id'] ?>" class="btn-delete" onclick="return confirm('¿Eliminar esta categoría?');">
                                    <i class="fa-solid fa-trash"></i> Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
