<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/Auth.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Email y contraseña son obligatorios.';
    }

    if (empty($errors)) {
        $auth = new Auth($pdo);
        $user = $auth->login($email, $password);
        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nombre' => $user['nombre'],
                'email' => $user['email'],
                'rol' => $user['rol'],
            ];
            header('Location: index.php');
            exit;
        }
        $errors[] = 'Credenciales inválidas.';
    }
}
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Baristas</title>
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
        .login-wrapper { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; max-width: 100rem; width: 100%; }
        .form-section { background: #fff; padding: 3rem; border-radius: 1.5rem; box-shadow: 0 8px 32px rgba(0,0,0,0.1); display: flex; flex-direction: column; justify-content: center; }
        .form-section h1 { font-size: 2.5rem; margin-bottom: 0.5rem; color: #151515; }
        .form-section .subtitle { color: #999; font-size: 1.3rem; margin-bottom: 2rem; }
        .form-group { margin-bottom: 1.8rem; }
        .form-group label { display: block; margin-bottom: 0.8rem; font-weight: 600; color: #333; font-size: 1.2rem; }
        .form-group input { width: 100%; padding: 1rem 1.2rem; border: 2px solid #e0e0e0; border-radius: 0.8rem; font-size: 1.3rem; font-family: inherit; transition: all 0.3s ease; }
        .form-group input:focus { outline: none; border-color: #c7a17a; box-shadow: 0 0 0 3px rgba(199, 161, 122, 0.1); }
        .submit-btn { width: 100%; padding: 1.2rem; background: linear-gradient(135deg, #c7a17a 0%, #b8935f 100%); color: #fff; border: none; border-radius: 0.8rem; font-size: 1.4rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; margin-top: 1rem; }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 16px rgba(199, 161, 122, 0.3); }
        .submit-btn:active { transform: translateY(0); }
        .error-list { background: #ffebee; border-left: 4px solid #e74c3c; padding: 1.2rem; border-radius: 0.5rem; margin-bottom: 1.5rem; }
        .error-list ul { list-style: none; }
        .error-list li { color: #c62828; font-size: 1.2rem; margin-bottom: 0.5rem; }
        .error-list li:last-child { margin-bottom: 0; }
        .divider { text-align: center; margin: 2rem 0; color: #999; font-size: 1.2rem; }
        .footer-text { text-align: center; margin-top: 2rem; color: #666; font-size: 1.3rem; }
        .footer-text a { color: #c7a17a; text-decoration: none; font-weight: 600; }
        .footer-text a:hover { text-decoration: underline; }
        .info-section { display: flex; flex-direction: column; justify-content: center; padding: 2rem; }
        .info-section h2 { font-size: 2.2rem; margin-bottom: 2rem; color: #151515; }
        .info-box { display: flex; gap: 1.5rem; margin-bottom: 2rem; }
        .info-box i { font-size: 2.5rem; color: #c7a17a; min-width: 3rem; }
        .info-box div h3 { font-size: 1.4rem; margin-bottom: 0.3rem; color: #333; }
        .info-box div p { color: #999; font-size: 1.2rem; }
        @media (max-width: 768px) {
            .login-wrapper { grid-template-columns: 1fr; gap: 2rem; }
            .form-section { padding: 2rem; }
            .form-section h1 { font-size: 2rem; }
            .info-section { display: none; }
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
            <a href="register.php">Registrarse</a>
        </div>
    </div>
</nav>

<main>
    <div class="login-wrapper">
        <div class="form-section">
            <h1>Bienvenido</h1>
            <p class="subtitle">Inicia sesión en tu cuenta</p>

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
                <div class="form-group">
                    <label><i class="fa-solid fa-envelope"></i> Correo electrónico</label>
                    <input type="email" name="email" placeholder="tu@ejemplo.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus>
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-lock"></i> Contraseña</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fa-solid fa-arrow-right"></i> Iniciar sesión
                </button>
            </form>

            <div class="footer-text">
                ¿No tienes cuenta? <a href="register.php">Regístrate aquí</a>
            </div>
        </div>

        <div class="info-section">
            <h2>¿Por qué unirse?</h2>
            
            <div class="info-box">
                <i class="fa-solid fa-truck"></i>
                <div>
                    <h3>Envío rápido</h3>
                    <p>Entrega en 3-5 días hábiles a tu puerta</p>
                </div>
            </div>

            <div class="info-box">
                <i class="fa-solid fa-shield"></i>
                <div>
                    <h3>Compras seguras</h3>
                    <p>Protección de datos con encriptación SSL</p>
                </div>
            </div>

            <div class="info-box">
                <i class="fa-solid fa-undo"></i>
                <div>
                    <h3>Devoluciones fáciles</h3>
                    <p>30 días para devolver tus compras</p>
                </div>
            </div>

            <div class="info-box">
                <i class="fa-solid fa-headset"></i>
                <div>
                    <h3>Soporte 24/7</h3>
                    <p>Atención al cliente siempre disponible</p>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>
