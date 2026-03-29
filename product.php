<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/Product.php';
require_once __DIR__ . '/app/Auth.php';
require_once __DIR__ . '/app/Cart.php';
require_once __DIR__ . '/app/Category.php';
require_once __DIR__ . '/app/Review.php';

$productModel = new Product($pdo);
$categoryModel = new Category($pdo);
$cart = new Cart($pdo);
$reviewModel = new Review($pdo);

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = $productModel->getById($productId);
if (!$product) {
    http_response_code(404);
    echo "<h1>Producto no encontrado</h1>";
    exit;
}

$isLoggedIn = isset($_SESSION['user']);
$userId = $isLoggedIn ? (int)$_SESSION['user']['id'] : null;

// Enviar reseña
$reviewError = null;
$reviewSuccess = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!$isLoggedIn) {
        $reviewError = 'Debes iniciar sesión para dejar una reseña.';
    } else {
        $rating = max(1, min(5, (int)($_POST['rating'] ?? 1)));
        $comment = trim($_POST['comment'] ?? '');

        if (empty($comment)) {
            $reviewError = 'El comentario no puede ir vacío.';
        } else {
            if ($reviewModel->create($userId, $productId, $rating, $comment)) {
                $reviewSuccess = 'Reseña publicada con éxito.';
                header('Location: product.php?id=' . $productId . '&review_posted=1');
                exit;
            } else {
                $reviewError = 'No se pudo guardar la reseña. Intenta de nuevo.';
            }
        }
    }
}

if (isset($_GET['review_posted'])) {
    $reviewSuccess = 'Gracias por tu comentario. Tu reseña se ha agregado correctamente.';
}

$categorias = $categoryModel->getAll();
$reviews = $reviewModel->getByProduct($productId);
$averageRating = $reviewModel->getAverageRating($productId);
$reviewCount = $reviewModel->getCountByProduct($productId);
$cartCount = $cart->getCount();

function starIcons(float $avg)
{
    $full = floor($avg);
    $half = ($avg - $full) >= 0.5;
    $output = '';
    for ($i = 0; $i < 5; $i++) {
        if ($i < $full) {
            $output .= '<i class="fa-solid fa-star" style="color: var(--primary-color);"></i>';
        } elseif ($half) {
            $output .= '<i class="fa-solid fa-star-half-stroke" style="color: var(--primary-color);"></i>';
            $half = false;
        } else {
            $output .= '<i class="fa-regular fa-star" style="color: #ccc;"></i>';
        }
    }
    return $output;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($product['nombre']) ?> - Baristas</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<header>
    <div class="container-hero">
        <div class="container hero">
            <div class="customer-support">
                <i class="fa-solid fa-headset"></i>
                <div class="content-customer-support">
                    <span class="text">Soporte al cliente</span>
                    <span class="number">+57 318 276 6005</span>
                </div>
            </div>
            <div class="container-logo">
                <i class="fa-solid fa-mug-hot"></i>
                <h1 class="logo"><a href="index.php">Baristas</a></h1>
            </div>
            <div class="container-user">
                <?php if ($isLoggedIn): ?>
                    <div class="user-profile">
                        <i class="fa-solid fa-circle-user" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                        <div>
                            <div>Hola, <strong><?= htmlspecialchars($_SESSION['user']['nombre']) ?></strong></div>
                            <a href="mis_pedidos.php" style="color: var(--primary-color); text-decoration: none; font-size: 1.1rem;">Mis pedidos</a> |
                            <a href="perfil.php" style="color: var(--primary-color); text-decoration: none; font-size: 1.1rem;">Mi perfil</a>
                        </div>
                    </div>
                    <a href="?action=logout" class="logout-btn"><i class="fa-solid fa-sign-out-alt"></i> Salir</a>
                <?php else: ?>
                    <div class="user-auth-buttons">
                        <a href="login.php" class="auth-btn auth-btn-login"><i class="fa-solid fa-sign-in-alt"></i> Iniciar sesión</a>
                        <a href="register.php" class="auth-btn auth-btn-register"><i class="fa-solid fa-user-plus"></i> Registrarse</a>
                    </div>
                <?php endif; ?>
                <a href="cart.php" class="cart-icon-btn" title="Ver carrito"><i class="fa-solid fa-shopping-cart"></i><span class="cart-badge"><?=$cartCount?></span></a>
            </div>
        </div>
    </div>
    <div class="container-navbar">
        <nav class="navbar container">
            <i class="fa-solid fa-bars"></i>
            <ul class="menu">
                <li><a href="index.php">Inicio</a></li>
                <li><a href="admin/dashboard.php">Admin</a></li>
            </ul>
            <form class="search-form" method="GET" action="index.php">
                <input type="search" name="q" placeholder="Buscar..." />
                <button class="btn-search" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </nav>
    </div>
</header>
<main class="main-content">
    <section class="container" style="padding: 3rem 0;">
        <div class="product-detail-grid">
            <div class="product-image">
                <img src="<?= htmlspecialchars($product['imagen'] ?: 'img/cafe-irish.jpg') ?>" alt="<?= htmlspecialchars($product['nombre']) ?>" />
            </div>
            <div class="product-info">
                <h1><?= htmlspecialchars($product['nombre']) ?></h1>
                <div class="rating-count">
                    <div class="stars"><?= starIcons($averageRating) ?></div>
                    <span>(<?= $reviewCount ?> reseñas)</span>
                </div>
                <p><?= nl2br(htmlspecialchars($product['descripcion'])) ?></p>
                <p class="price-detail">
                    <strong>$<?= number_format((float)$product['precio'],2) ?></strong>
                    <?php if (!empty($product['precio_anterior'])): ?>
                        <span>$<?= number_format((float)$product['precio_anterior'],2) ?></span>
                    <?php endif; ?>
                </p>
                <a href="cart.php" class="btn-add-cart">Ver carrito</a>
            </div>
        </div>

        <div class="review-section">
            <h2>Reseñas</h2>
            <?php if ($reviewError): ?><p class="alert-error"><?=htmlspecialchars($reviewError)?></p><?php endif; ?>
            <?php if ($reviewSuccess): ?><p class="alert-success"><?=htmlspecialchars($reviewSuccess)?></p><?php endif; ?>

            <?php if ($isLoggedIn): ?>
                <form method="POST" class="review-form">
                    <label for="rating">Calificación</label>
                    <select id="rating" name="rating" required>
                        <option value="5">5 - Excelente</option>
                        <option value="4">4 - Muy bueno</option>
                        <option value="3">3 - Bueno</option>
                        <option value="2">2 - Regular</option>
                        <option value="1">1 - Malo</option>
                    </select>

                    <label for="comment">Comentario</label>
                    <textarea id="comment" name="comment" rows="4" required placeholder="Cuéntanos tu experiencia..."></textarea>

                    <button type="submit" name="submit_review" class="btn-submit">Enviar reseña</button>
                </form>
            <?php else: ?>
                <p>Debes <a href="login.php">iniciar sesión</a> para dejar una reseña.</p>
            <?php endif; ?>

            <?php if (count($reviews) === 0): ?>
                <p>No hay reseñas todavía, sé el primero.</p>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="review-item">
                        <div class="review-meta">
                            <strong><?= htmlspecialchars($review['usuario_nombre']) ?></strong>
                            <time><?= date('d/m/Y H:i', strtotime($review['creado_at'])) ?></time>
                        </div>
                        <div class="review-stars"><?= starIcons($review['rating']) ?></div>
                        <p><?= nl2br(htmlspecialchars($review['comentario'])) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>
<footer class="footer">
    <div class="container container-footer">
        <div class="menu-footer">
            <div class="contact-info">
                <p class="title-footer">Información de Contacto</p>
                <ul>
                    <li>Dirección: Ibagué, Tolima</li>
                    <li>Teléfono: +57 318 276 6005</li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p>Desarrollado por Programación para el Mundo &copy; <?= date('Y') ?></p>
        </div>
    </div>
</footer>
</body>
</html>