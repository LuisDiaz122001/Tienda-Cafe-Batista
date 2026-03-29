<?php
session_start();

// Verificar que el usuario esté logueado
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido confirmado - Baristas</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        .confirmation-container { max-width: 70rem; margin: 4rem auto; padding: 2rem; text-align: center; background: #fff; border-radius: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .success-icon { font-size: 4rem; color: #4caf50; margin-bottom: 1rem; }
        .confirmation-container h1 { font-size: 2.5rem; margin-bottom: 1rem; }
        .confirmation-container p { font-size: 1.4rem; color: #666; margin-bottom: 2rem; }
        .order-number { font-size: 1.6rem; background: #f9f5f0; padding: 1.5rem; border-radius: 0.5rem; margin-bottom: 2rem; }
        .order-number strong { color: var(--primary-color); }
        .next-steps { background: #e8f5e9; padding: 1.5rem; border-radius: 0.5rem; margin-bottom: 2rem; text-align: left; }
        .next-steps h3 { margin-bottom: 1rem; }
        .next-steps ul { list-style: none; padding: 0; }
        .next-steps li { padding: 0.5rem 0; }
        .next-steps li:before { content: "✓ "; color: #4caf50; font-weight: bold; margin-right: 0.5rem; }
        .btn-group { display: flex; gap: 1rem; justify-content: center; }
        .btn-primary, .btn-secondary { padding: 1rem 2rem; border: none; border-radius: 0.5rem; font-size: 1.3rem; cursor: pointer; text-decoration: none; }
        .btn-primary { background: var(--primary-color); color: #fff; }
        .btn-secondary { background: #999; color: #fff; }
        .btn-primary:hover { background: #b8935f; }
        .btn-secondary:hover { background: #777; }
    </style>
</head>
<body>
<header class="container-hero">
    <div class="container hero">
        <div class="container-logo">
            <i class="fa-solid fa-mug-hot"></i>
            <h1 class="logo"><a href="index.php">Baristas</a></h1>
        </div>
    </div>
</header>

<main class="confirmation-container">
    <div class="success-icon">
        <i class="fa-solid fa-check-circle"></i>
    </div>
    
    <h1>¡Pedido confirmado!</h1>
    <p>Gracias por tu compra, <?= htmlspecialchars($_SESSION['user']['nombre']) ?></p>
    
    <div class="order-number">
        Tu número de pedido es: <strong>#<?= mt_rand(100000, 999999) ?></strong>
    </div>

    <div class="next-steps">
        <h3>Próximos pasos:</h3>
        <ul>
            <li>Recibirás un email de confirmación en los próximos minutos</li>
            <li>Tu pedido será procesado dentro de 24 horas</li>
            <li>Será enviado a tu dirección en 3-5 días hábiles</li>
            <li>Podrás rastrear tu envío desde tu cuenta</li>
        </ul>
    </div>

    <div class="btn-group">
        <a href="index.php" class="btn-primary">Continuar comprando</a>
        <a href="mis_pedidos.php" class="btn-secondary">Ver mis pedidos</a>
    </div>
</main>
</body>
</html>
