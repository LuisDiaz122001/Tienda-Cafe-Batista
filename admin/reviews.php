<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/Review.php';

Auth::requireAdmin();

$reviewModel = new Review($pdo);

if (isset($_GET['delete'])) {
    $reviewModel->delete((int)$_GET['delete']);
    header('Location: reviews.php');
    exit;
}

$reviews = $reviewModel->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin - Reseñas</title>
    <link rel="stylesheet" href="../style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<div class="admin-header container">
    <h1 class="page-title">Gestión de Reseñas</h1>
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
        <a href="reviews.php"><i class="fa-solid fa-star"></i> Reseñas</a>
    </nav>

    <div class="table-section">
        <?php if (empty($reviews)): ?>
            <div class="empty">
                <i class="fa-solid fa-inbox"></i>
                <p>No hay reseñas aún</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Producto</th>
                        <th>Rating</th>
                        <th>Comentario</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $rev): ?>
                        <tr>
                            <td><?= $rev['id'] ?></td>
                            <td><?= htmlspecialchars($rev['usuario_nombre']) ?></td>
                            <td><?= htmlspecialchars($rev['producto_nombre']) ?></td>
                            <td><?= (int)$rev['rating'] ?> / 5</td>
                            <td><?= htmlspecialchars(substr($rev['comentario'], 0, 80)) ?>...</td>
                            <td><?= date('d/m/Y H:i', strtotime($rev['creado_at'])) ?></td>
                            <td>
                                <a href="reviews.php?delete=<?= (int)$rev['id'] ?>" class="btn-delete" onclick="return confirm('Eliminar reseña?');">Eliminar</a>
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