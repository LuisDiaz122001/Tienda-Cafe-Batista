<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/Category.php';

Auth::requireAdmin();

$categoryModel = new Category($pdo);
$categoria = null;
$isEditing = false;

// Verificar si estamos editando
if (isset($_GET['id'])) {
    $isEditing = true;
    $categoria = $categoryModel->getById((int)$_GET['id']);
    if (!$categoria) {
        die('Categoría no encontrada');
    }
}

$pageTitle = $isEditing ? 'Editar Categoría' : 'Nueva Categoría';
$breadcrumbs = ['Dashboard' => 'dashboard.php', 'Categorías' => 'categorias.php', $pageTitle => ''];

// Verificar si estamos editando
if (isset($_GET['id'])) {
    $isEditing = true;
    $categoria = $categoryModel->getById((int)$_GET['id']);
    if (!$categoria) {
        die('Categoría no encontrada');
    }
}

// Procesar formulario
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');

    // Validaciones
    if (empty($nombre)) {
        $errors[] = 'El nombre de la categoría es requerido';
    }

    if (empty($errors)) {
        if ($isEditing) {
            $categoryModel->update((int)$_GET['id'], $nombre);
        } else {
            $categoryModel->create($nombre);
        }
        header('Location: categorias.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?= $isEditing ? 'Editar' : 'Nueva' ?> Categoría</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        body { background: #f5f5f5; }
        .admin-header { background: #fff; padding: 1.5rem; border-bottom: 1px solid #eee; margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; }
        .page-title { font-size: 2.5rem; color: #333; margin: 0; }
        .container-page { padding: 0 2rem; }
        .form-section { background: #fff; padding: 2rem; border-radius: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; color: #333; font-size: 1.3rem; }
        input[type="text"] { width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 0.5rem; font-size: 1.3rem; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        input[type="text"]:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 5px rgba(207, 159, 94, 0.2); }
        .form-actions { display: flex; gap: 1rem; margin-top: 2rem; }
        .btn-submit, .btn-cancel { padding: 1rem 2rem; border: none; border-radius: 0.5rem; font-size: 1.3rem; cursor: pointer; transition: all 0.3s; font-weight: 600; }
        .btn-submit { background: var(--primary-color); color: #fff; }
        .btn-submit:hover { background: #b8935f; }
        .btn-cancel { background: #999; color: #fff; text-decoration: none; display: inline-block; }
        .btn-cancel:hover { background: #777; }
        .alert { padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; }
        .alert-error { background: #ffebee; color: #c62828; }
        .alert-error ul { margin: 0; padding-left: 1.5rem; }
        .breadcrumb { margin-bottom: 2rem; font-size: 1.3rem; color: #666; }
        .breadcrumb a { color: var(--primary-color); text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }
    </style>
</head>
<body class="admin-page">
<?php include __DIR__ . '/_header.php'; ?>

<div class="admin-header container">
    <h1 class="page-title"><?= $isEditing ? 'Editar' : 'Nueva' ?> Categoría</h1>
    <div>
        <a href="dashboard.php">Dashboard</a> |
        <a href="../index.php?action=logout">Cerrar sesión</a>
    </div>
</div>

<main class="container container-page">
    <div class="breadcrumb">
        <a href="dashboard.php"><i class="fa-solid fa-home"></i> Dashboard</a> /
        <a href="categorias.php"><i class="fa-solid fa-folder"></i> Categorías</a> /
        <span><?= $isEditing ? 'Editar' : 'Nueva' ?> Categoría</span>
    </div>

    <div class="form-section">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="nombre">Nombre de la categoría <span style="color: #e74c3c;">*</span></label>
                <input 
                    type="text" 
                    id="nombre" 
                    name="nombre" 
                    value="<?= $categoria ? htmlspecialchars($categoria['nombre']) : '' ?>"
                    placeholder="Ej: Espressos, Tés, Accesorios..."
                    required
                />
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-save"></i> 
                    <?= $isEditing ? 'Actualizar' : 'Crear' ?> Categoría
                </button>
                <a href="categorias.php" class="btn-cancel">
                    <i class="fa-solid fa-times"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</main>
</body>
</html>
