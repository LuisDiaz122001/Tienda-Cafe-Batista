<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/Auth.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($nombre === '' || $email === '' || $password === '') {
        $errors[] = 'Nombre, email y contraseña son obligatorios.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email no es válido.';
    }
    if ($password !== $password2) {
        $errors[] = 'Las contraseñas no coinciden.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'La contraseña debe tener al menos 6 caracteres.';
    }

    if (empty($errors)) {
        // verificar email existente
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email');
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Ese email ya está registrado.';
        } else {
            $created = (new Auth($pdo))->register($nombre, $email, $password);
            if ($created) {
                $_SESSION['user'] = [
                    'nombre' => $nombre,
                    'email' => $email,
                    'rol' => 'cliente',
                ];
                header('Location: index.php');
                exit;
            }
            $errors[] = 'Error al registrar usuario. Intenta nuevamente.';
        }
    }
}
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Baristas</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background: linear-gradient(135deg, #f9f5f0 0%, #fff 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Poppins', sans-serif;
        }
        .navbar { background: #fff; padding: 1.5rem 0; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .navbar-brand { display: flex; align-items: center; gap: 1rem; text-decoration: none; }
        .navbar-brand i { font-size: 3rem; color: #c7a17a; }
        .navbar-brand span { font-size: 1.8rem; font-weight: 700; color: #151515; text-transform: uppercase; letter-spacing: -1px; }
        .navbar-menu { display: flex; gap: 2rem; }
        .navbar-menu a { color: #c7a17a; text-decoration: none; font-size: 1.2rem; font-weight: 500; }
        .navbar-menu a:hover { color: #151515; }
        main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 3rem 1rem; }
        .register-wrapper { max-width: 55rem; width: 100%; background: #fff; padding: 3rem; border-radius: 1.5rem; box-shadow: 0 8px 32px rgba(0,0,0,0.1); }
        .register-wrapper h1 { font-size: 2.5rem; margin-bottom: 0.5rem; color: #151515; text-align: center; }
        .register-wrapper .subtitle { color: #999; font-size: 1.3rem; margin-bottom: 2rem; text-align: center; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .form-row.full { grid-template-columns: 1fr; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.8rem; font-weight: 600; color: #333; font-size: 1.2rem; }
        .form-group input { width: 100%; padding: 1rem 1.2rem; border: 2px solid #e0e0e0; border-radius: 0.8rem; font-size: 1.3rem; font-family: inherit; transition: all 0.3s ease; }
        .form-group input:focus { outline: none; border-color: #c7a17a; box-shadow: 0 0 0 3px rgba(199, 161, 122, 0.1); }
        .password-info { background: #f0f8ff; border-left: 4px solid #2196f3; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; font-size: 1.2rem; color: #555; }
        .password-info ul { list-style: none; margin-left: 0; }
        .password-info li { margin-bottom: 0.5rem; }
        .password-info li:before { content: "✓ "; color: #4caf50; font-weight: bold; margin-right: 0.5rem; }
        .submit-btn { width: 100%; padding: 1.2rem; background: linear-gradient(135deg, #c7a17a 0%, #b8935f 100%); color: #fff; border: none; border-radius: 0.8rem; font-size: 1.4rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; margin-top: 1rem; }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 16px rgba(199, 161, 122, 0.3); }
        .submit-btn:active { transform: translateY(0); }
        .error-list { background: #ffebee; border-left: 4px solid #e74c3c; padding: 1.2rem; border-radius: 0.5rem; margin-bottom: 1.5rem; }
        .error-list ul { list-style: none; }
        .error-list li { color: #c62828; font-size: 1.2rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem; }
        .error-list li:last-child { margin-bottom: 0; }
        .footer-text { text-align: center; margin-top: 1.5rem; color: #666; font-size: 1.3rem; }
        .footer-text a { color: #c7a17a; text-decoration: none; font-weight: 600; }
        .footer-text a:hover { text-decoration: underline; }
        .terms { color: #999; font-size: 1.2rem; margin-top: 1.5rem; }
        .terms a { color: #c7a17a; text-decoration: none; }
        @media (max-width: 768px) {
            .register-wrapper { padding: 2rem; }
            .register-wrapper h1 { font-size: 2rem; }
            .form-row { grid-template-columns: 1fr; }
            .navbar { padding: 1rem; }
            .navbar-brand span { font-size: 1.5rem; }
        }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
        <a href="index.php" class="navbar-brand">
            <i class="fa-solid fa-mug-hot"></i>
            <span>Baristas</span>
        </a>
        <div class="navbar-menu">
            <a href="index.php">Home</a>
            <a href="login.php">Iniciar sesión</a>
        </div>
    </div>
</nav>

<main>
    <div class="register-wrapper">
        <h1>Crear tu cuenta</h1>
        <p class="subtitle">Únete a nuestra comunidad de café amantes</p>

        <?php if ($errors): ?>
            <div class="error-list">
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-row full">
                <div class="form-group">
                    <label><i class="fa-solid fa-user"></i> Nombre completo</label>
                    <input type="text" name="nombre" placeholder="Juan Pérez" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required autofocus>
                </div>
            </div>

            <div class="form-row full">
                <div class="form-group">
                    <label><i class="fa-solid fa-envelope"></i> Correo electrónico</label>
                    <input type="email" name="email" placeholder="tu@ejemplo.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><i class="fa-solid fa-lock"></i> Contraseña</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <div class="form-group">
                    <label><i class="fa-solid fa-lock-open"></i> Confirmar contraseña</label>
                    <input type="password" name="password2" placeholder="••••••••" required>
                </div>
            </div>

            <div class="password-info">
                <strong>Requisitos de contraseña:</strong>
                <ul>
                    <li>Mínimo 6 caracteres</li>
                    <li>Mayúsculas y minúsculas recomendadas</li>
                    <li>Números y símbolos para mayor seguridad</li>
                </ul>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-user-plus"></i> Crear cuenta
            </button>

            <p class="terms">
                <i class="fa-solid fa-shield"></i> Al registrarte, aceptas nuestros 
                <a href="#">términos de servicio</a> y 
                <a href="#">política de privacidad</a>
            </p>
        </form>

        <div class="footer-text">
            ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
        </div>
    </div>
</main>
</body>
</html>
