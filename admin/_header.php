<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../app/Auth.php';
Auth::requireAdmin();

$userName = htmlspecialchars($_SESSION['user']['nombre'] ?? 'Admin');
$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? 'Panel de Control';
?>
<header>
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 0;">
        <h1 class="logo admin-title" style="margin: 0;"><?= htmlspecialchars($pageTitle) ?></h1>
        <div class="admin-top-links">
            <span class="admin-user">👤 <?= $userName ?></span>
            <a href="dashboard.php" class="admin-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="../index.php" class="admin-link">Tienda</a>
            <a href="../index.php?action=logout" class="admin-link">Cerrar sesión</a>
        </div>
    </div>
</header>

<nav class="nav-menu admin-nav">
    <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
    <a href="productos.php" class="<?= $currentPage === 'productos.php' ? 'active' : '' ?>"><i class="fa-solid fa-box"></i> Productos</a>
    <a href="categorias.php" class="<?= $currentPage === 'categorias.php' ? 'active' : '' ?>"><i class="fa-solid fa-folder"></i> Categorías</a>
    <a href="pedidos.php" class="<?= $currentPage === 'pedidos.php' ? 'active' : '' ?>"><i class="fa-solid fa-shopping-cart"></i> Pedidos</a>
    <a href="usuarios.php" class="<?= $currentPage === 'usuarios.php' ? 'active' : '' ?>"><i class="fa-solid fa-users"></i> Usuarios</a>
    <a href="reviews.php" class="<?= $currentPage === 'reviews.php' ? 'active' : '' ?>"><i class="fa-solid fa-star"></i> Reseñas</a>
</nav>
