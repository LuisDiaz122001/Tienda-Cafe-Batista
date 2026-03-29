<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Auth.php';

Auth::requireAdmin();

$pageTitle = 'Gestión de Usuarios';
$breadcrumbs = ['Dashboard' => 'dashboard.php', 'Usuarios' => ''];
$authModel = new Auth($pdo);
$users = $authModel->getAllUsers();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['user_id'], $_POST['role'])) {
        // Actualizar rol
        $userId = (int)$_POST['user_id'];
        $role = trim($_POST['role']);
        if (in_array($role, ['cliente', 'admin'])) {
            $authModel->updateRole($userId, $role);
            $message = 'Rol actualizado correctamente.';
        } else {
            $message = 'Rol inválido.';
        }
    } elseif (isset($_POST['name'], $_POST['email'], $_POST['password'], $_POST['role'])) {
        // Crear usuario
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $role = trim($_POST['role']);
        if (empty($name) || empty($email) || empty($password) || !in_array($role, ['cliente', 'admin'])) {
            $message = 'Todos los campos son obligatorios y el rol debe ser válido.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Email inválido.';
        } elseif (strlen($password) < 6) {
            $message = 'La contraseña debe tener al menos 6 caracteres.';
        } else {
            if ($authModel->register($name, $email, $password, $role)) {
                $message = 'Usuario creado correctamente.';
                $users = $authModel->getAllUsers(); // Recargar lista
            } else {
                $message = 'Error al crear usuario. El email ya existe.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Baristas</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body class="admin-page">
<?php include __DIR__.'/_header.php'; ?>

<main class="container container-page">

    <?php if ($message): ?>
        <div class="admin-ribbon" style="background: #d4edda; color: #155724; border-color: #c3e6cb;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="form-section">
        <h2>Agregar Nuevo Usuario</h2>
        <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr auto; gap: 1rem; align-items: end;">
            <div>
                <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Nombre</label>
                <input type="text" id="name" name="name" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 0.5rem;">
            </div>
            <div>
                <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Email</label>
                <input type="email" id="email" name="email" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 0.5rem;">
            </div>
            <div>
                <label for="password" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Contraseña</label>
                <input type="password" id="password" name="password" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 0.5rem;">
            </div>
            <div>
                <label for="role" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Rol</label>
                <select id="role" name="role" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 0.5rem;">
                    <option value="cliente">Cliente</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit" class="btn" style="height: fit-content;">Crear Usuario</button>
        </form>
    </div>

    <div class="table-section">
        <?php if (empty($users)): ?>
            <p class="empty">No hay usuarios registrados.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Fecha Registro</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td>#<?= (int)$user['id'] ?></td>
                            <td><?= htmlspecialchars($user['nombre']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><span class="role-badge role-<?= $user['rol'] ?>"><?= htmlspecialchars($user['rol']) ?></span></td>
                            <td><?= date('d/m/Y', strtotime($user['creado_at'])) ?></td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="user_id" value="<?= (int)$user['id'] ?>">
                                    <select name="role">
                                        <option value="cliente" <?= $user['rol'] === 'cliente' ? 'selected' : '' ?>>Cliente</option>
                                        <option value="admin" <?= $user['rol'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                    </select>
                                    <button type="submit" class="btn">Actualizar</button>
                                </form>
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