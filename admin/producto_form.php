<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Product.php';
require_once __DIR__ . '/../app/Auth.php';

Auth::requireAdmin();
$productModel = new Product($pdo);

$editMode = false;
$producto = ['nombre' => '', 'descripcion' => '', 'precio' => '', 'precio_anterior' => '', 'descuento' => '', 'stock' => '', 'categoria_id' => '', 'imagen' => ''];

if (isset($_GET['id'])) {
    $editMode = true;
    $producto = $productModel->getById((int)$_GET['id']) ?: $producto;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombre' => trim($_POST['nombre'] ?? ''),
        'descripcion' => trim($_POST['descripcion'] ?? ''),
        'precio' => number_format((float)($_POST['precio'] ?? 0), 2, '.', ''),
        'precio_anterior' => number_format((float)($_POST['precio_anterior'] ?? 0), 2, '.', ''),
        'descuento' => (int)($_POST['descuento'] ?? 0),
        'stock' => (int)($_POST['stock'] ?? 0),
        'categoria_id' => (int)($_POST['categoria_id'] ?? 0),
        'imagen' => trim($_POST['imagen'] ?? ''),
    ];

    if ($data['nombre'] === '' || $data['precio'] <= 0) {
        $message = 'Nombre y precio son obligatorios y precio debe ser mayor a 0.';
    } else {
        if ($editMode) {
            $ok = $productModel->update((int)$_GET['id'], $data);
            $message = $ok ? 'Producto actualizado.' : 'Error al actualizar producto.';
        } else {
            $ok = $productModel->create($data);
            $message = $ok ? 'Producto creado.' : 'Error al crear producto.';
        }
        if ($ok) {
            header('Location: productos.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $editMode ? 'Editar' : 'Nuevo' ?> producto</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        form { max-width: 70rem; margin: 2rem auto; display: grid; gap: 1rem; }
        input, select, textarea { padding: 0.8rem; font-size: 1.4rem; width: 100%; }
        button { width: fit-content; padding: 1rem 2rem; border:none; color:#fff; background:var(--primary-color); border-radius:1rem; }
        .error { color: #d32f2f; }
    </style>
</head>
<body>
<header class="container-hero">
    <div class="container hero">
        <div class="container-logo"><h1 class="logo"><?= $editMode ? 'Editar' : 'Agregar' ?> producto</h1></div>
        <div><a href="dashboard.php">Dashboard</a> | <a href="productos.php">Volver al listado</a></div>
    </div>
</header>
<main class="container">
    <?php if ($message): ?>
        <p class="error"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
        <textarea name="descripcion" placeholder="Descripción"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
        <input type="number" step="0.01" name="precio" placeholder="Precio" value="<?= htmlspecialchars($producto['precio']) ?>" required>
        <input type="number" step="0.01" name="precio_anterior" placeholder="Precio anterior" value="<?= htmlspecialchars($producto['precio_anterior']) ?>">
        <input type="number" name="descuento" placeholder="Descuento (%)" value="<?= htmlspecialchars($producto['descuento']) ?>">
        <input type="number" name="stock" placeholder="Stock" value="<?= htmlspecialchars($producto['stock']) ?>" required>
        <input type="number" name="categoria_id" placeholder="ID categoría (opcional)" value="<?= htmlspecialchars($producto['categoria_id']) ?>">
        <input type="text" name="imagen" placeholder="URL imagen" value="<?= htmlspecialchars($producto['imagen']) ?>">
        <button type="submit"><?= $editMode ? 'Actualizar' : 'Crear' ?></button>
    </form>
</main>
</body>
</html>
