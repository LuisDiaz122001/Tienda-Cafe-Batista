<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/Category.php';

Auth::requireAdmin();

$pageTitle = 'Categorías';
$breadcrumbs = ['Dashboard' => 'dashboard.php', 'Categorías' => ''];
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
</head>
<body class="admin-page">
<?php include __DIR__ . '/_header.php'; ?>

<main class="container container-page">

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
