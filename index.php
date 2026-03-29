<?php
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/Product.php';
require_once __DIR__ . '/app/Auth.php';
require_once __DIR__ . '/app/Cart.php';
require_once __DIR__ . '/app/Category.php';
require_once __DIR__ . '/app/Review.php';

$productModel = new Product($pdo);
$authModel = new Auth($pdo);
$cart = new Cart($pdo);
$categoryModel = new Category($pdo);
$reviewModel = new Review($pdo);

// Acción de login
$loginError = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $loginError = 'Correo y contraseña son obligatorios.';
    } else {
        $user = $authModel->login($email, $password);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nombre' => $user['nombre'],
                'email' => $user['email'],
                'rol' => $user['rol'],
            ];
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $loginError = 'Credenciales incorrectas.';
    }
}

// Acción logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['user']);
    session_destroy();
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

// Obtener categoría seleccionada
$selectedCategory = isset($_GET['category']) ? (int)$_GET['category'] : null;

// Obtener productos
if ($selectedCategory) {
    $productos = $productModel->getByCategory($selectedCategory);
} else {
    $productos = $productModel->getAll();
}

$categorias = $categoryModel->getAll();

// Construir un menú didáctico basado en categorías, con fallback a nombres populares.
$preferredNames = ['Moca', 'Helado', 'Expreso', 'Capuchino'];
$categoriasByName = [];
foreach ($categorias as $cat) {
    $categoriasByName[strtolower(trim($cat['nombre']))] = $cat;
}

$mainMenuCategories = [];
$includedCategoryIds = [];
foreach ($preferredNames as $name) {
    $key = strtolower($name);
    if (isset($categoriasByName[$key])) {
        $mainMenuCategories[] = $categoriasByName[$key];
        $includedCategoryIds[] = $categoriasByName[$key]['id'];
    }
}

// si no hay coincidencias, tomar las primeras 4 categorías disponibles
if (empty($mainMenuCategories)) {
    $mainMenuCategories = array_slice($categorias, 0, 4);
    $includedCategoryIds = array_map(function ($cat) {
        return $cat['id'];
    }, $mainMenuCategories);
}

$moreCategories = array_values(array_filter($categorias, function ($cat) use ($includedCategoryIds) {
    return !in_array($cat['id'], $includedCategoryIds);
}));

$isLoggedIn = isset($_SESSION['user']);
$userName = $isLoggedIn ? htmlspecialchars($_SESSION['user']['nombre']) : '';
$cartCount = $cart->getCount();

function starIcons(float $avg): string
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
    <title>Baristas - Tienda Café</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
                            <div>Hola, <strong><?= $userName ?></strong></div>
                            <a href="mis_pedidos.php" style="color: var(--primary-color); text-decoration: none; font-size: 1.1rem;">Mis pedidos</a> |
                            <a href="perfil.php" style="color: var(--primary-color); text-decoration: none; font-size: 1.1rem;">Mi perfil</a>
                        </div>
                    </div>
                    <a href="?action=logout" class="logout-btn" title="Cerrar sesión">
                        <i class="fa-solid fa-sign-out-alt"></i> Salir
                    </a>
                <?php else: ?>
                    <div class="user-auth-buttons">
                        <a href="login.php" class="auth-btn auth-btn-login">
                            <i class="fa-solid fa-sign-in-alt"></i> Iniciar sesión
                        </a>
                        <a href="register.php" class="auth-btn auth-btn-register">
                            <i class="fa-solid fa-user-plus"></i> Registrarse
                        </a>
                    </div>
                <?php endif; ?>
                
                <a href="cart.php" class="cart-icon-btn" title="Ver carrito">
                    <i class="fa-solid fa-shopping-cart"></i>
                    <span class="cart-badge"><?= $cartCount ?></span>
                </a>
            </div>
        </div>
    </div>

    <div class="container-navbar">
        <nav class="navbar container">
            <i class="fa-solid fa-bars"></i>
            <ul class="menu">
                <li><a href="index.php">Inicio</a></li>
                <?php foreach ($mainMenuCategories as $cat): ?>
                    <li><a href="index.php?category=<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></a></li>
                <?php endforeach; ?>

                <li class="menu-more">
                    <a href="#">Más</a>
                    <?php if (!empty($moreCategories)): ?>
                        <ul class="submenu">
                            <?php foreach ($moreCategories as $cat): ?>
                                <li><a href="index.php?category=<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </li>
                <li><a href="#reseñas">Reseñas</a></li>
            </ul>

            <form class="search-form" method="GET" action="index.php">
                <input type="search" name="q" placeholder="Buscar..." />
                <button class="btn-search" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
        </nav>
    </div>
</header>

<section class="banner">
    <div class="content-banner">
        <p>Café Delicioso</p>
        <h2>100% Natural <br />Café Fresco</h2>
        <a href="#top-products">Comprar ahora</a>
    </div>
</section>

<main class="main-content">
    <section class="container container-features">
        <div class="card-feature">
            <i class="fa-solid fa-plane-up"></i>
            <div class="feature-content">
                <span>Envío gratuito a nivel mundial</span>
                <p>En pedido superior a $150</p>
            </div>
        </div>
        <div class="card-feature">
            <i class="fa-solid fa-wallet"></i>
            <div class="feature-content">
                <span>Contrareembolso</span>
                <p>100% garantía de devolución de dinero</p>
            </div>
        </div>
        <div class="card-feature">
            <i class="fa-solid fa-gift"></i>
            <div class="feature-content">
                <span>Tarjeta regalo especial</span>
                <p>Ofrece bonos especiales con regalo</p>
            </div>
        </div>
        <div class="card-feature">
            <i class="fa-solid fa-headset"></i>
            <div class="feature-content">
                <span>Servicio al cliente 24/7</span>
                <p>LLámenos 24/7 al 123-456-7890</p>
            </div>
        </div>
    </section>

    <section class="container top-products" id="top-products">
        <h1 class="heading-1">Mejores Productos</h1>
        
        <!-- Filtro de categorías (mejorado visualmente) -->
        <section class="container categories-highlights">
            <h2>Explora por categoría</h2>
            <p>Selecciona el tipo de café que más te guste y encuentra los mejores productos.</p>
            <div class="categories-pill-list">
                <a href="index.php" class="category-pill <?= $selectedCategory === null ? 'active' : '' ?>">Todos</a>
                <?php foreach ($categorias as $cat): ?>
                    <a href="index.php?category=<?= (int)$cat['id'] ?>" class="category-pill <?= $selectedCategory === $cat['id'] ? 'active' : '' ?>">
                        <?= htmlspecialchars($cat['nombre']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="container-products">
            <?php if (empty($productos)): ?>
                <p>No hay productos disponibles. Agrega productos en la base de datos.</p>
            <?php endif; ?>

            <?php foreach ($productos as $producto): ?>
                <div class="card-product">
                    <div class="container-img">
                        <img src="<?= htmlspecialchars($producto['imagen'] ?: 'img/cafe-irish.jpg') ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>" />
                        <?php if (!empty($producto['descuento'])): ?>
                            <span class="discount">-<?= (int)$producto['descuento'] ?>%</span>
                        <?php endif; ?>
                        <div class="button-group">
                            <span><i class="fa-regular fa-eye"></i></span>
                            <span><i class="fa-regular fa-heart"></i></span>
                            <span><i class="fa-solid fa-code-compare"></i></span>
                        </div>
                    </div>
                    <div class="content-card-product">
                        <?php
                            $avgRating = $reviewModel->getAverageRating((int)$producto['id']);
                            $totalReviews = $reviewModel->getCountByProduct((int)$producto['id']);
                        ?>
                        <div class="stars">
                            <?= starIcons($avgRating) ?>
                            <span style="margin-left: 0.5rem; font-size: 1rem; color: #777;">(<?= $totalReviews ?>)</span>
                        </div>
                        <h3><a href="product.php?id=<?= (int)$producto['id'] ?>" class="product-link"><?= htmlspecialchars($producto['nombre']) ?></a></h3>
                        <div class="product-actions">
                            <a href="product.php?id=<?= (int)$producto['id'] ?>" class="link-button">Ver detalle</a>
                            <span class="add-cart" onclick="addToCart(<?= (int)$producto['id'] ?>)" title="Agregar al carrito"><i class="fa-solid fa-basket-shopping"></i></span>
                        </div>
                        <p class="price">
                            $<?= number_format((float)$producto['precio'], 2) ?>
                            <?php if (!empty($producto['precio_anterior'])): ?>
                                <span>$<?= number_format((float)$producto['precio_anterior'], 2) ?></span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php
    $recentReviews = $reviewModel->getAll();
    $recentReviews = array_slice($recentReviews, 0, 4);
    ?>

    <section id="reseñas" class="container reviews-section">
        <h2>Reseñas de la comunidad</h2>
        <p>Consulta la experiencia de otros clientes para elegir el café perfecto.</p>
        <div class="review-cards">
            <?php if (empty($recentReviews)): ?>
                <p>No hay reseñas todavía. Sé el primero en dejar una.</p>
            <?php endif; ?>
            <?php foreach ($recentReviews as $review): ?>
                <div class="card-review">
                    <h3><?= htmlspecialchars($review['producto_nombre']) ?></h3>
                    <div class="review-meta">por <strong><?= htmlspecialchars($review['usuario_nombre']) ?></strong> - <?= date('d/m/Y', strtotime($review['creado_at'])) ?></div>
                    <div class="review-stars"><?= starIcons((float)$review['rating']) ?></div>
                    <p><?= nl2br(htmlspecialchars($review['comentario'] ?: 'Sin comentario.')) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if (!$isLoggedIn): ?>
        <section class="container" id="index-login">
            <h1>Iniciar sesión</h1>
            <?php if ($loginError): ?>
                <p style="color: red; text-align: center; margin: 1rem 0;"><?= htmlspecialchars($loginError) ?></p>
            <?php endif; ?>
            <form method="POST">
                <input type="email" name="email" placeholder="Correo" required />
                <input type="password" name="password" placeholder="Contraseña" required />
                <button type="submit" name="login">Entrar</button>
            </form>
        </section>
    <?php endif; ?>
</main>

<footer class="footer">
    <div class="container container-footer">
        <div class="menu-footer">
            <div class="contact-info">
                <p class="title-footer">Información de Contacto</p>
                <ul>
                    <li>Dirección: Ibagué, Tolima</li>
                    <li>Teléfono: +57 318 276 6005</li>
                    <li>Fax: 55555300</li>
                    <li>Email: baristas@support.com</li>
                </ul>
                <div class="social-icons">
                    <span class="facebook"><i class="fa-brands fa-facebook-f"></i></span>
                    <span class="twitter"><i class="fa-brands fa-twitter"></i></span>
                    <span class="youtube"><i class="fa-brands fa-youtube"></i></span>
                    <span class="pinterest"><i class="fa-brands fa-pinterest-p"></i></span>
                    <span class="instagram"><i class="fa-brands fa-instagram"></i></span>
                </div>
            </div>
            <div class="information">
                <p class="title-footer">Información</p>
                <ul>
                    <li><a href="#">Acerca de Nosotros</a></li>
                    <li><a href="#">Información Delivery</a></li>
                    <li><a href="#">Políticas de Privacidad</a></li>
                    <li><a href="#">Términos y condiciones</a></li>
                    <li><a href="#">Contáctanos</a></li>
                </ul>
            </div>
            <div class="categories-list">
                <p class="title-footer">Categorías</p>
                <ul>
                    <?php foreach ($categorias as $cat): ?>
                        <li><a href="index.php?category=<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="my-account">
                <p class="title-footer">Mi cuenta</p>
                <ul>
                    <li><a href="#">Mi cuenta</a></li>
                    <li><a href="#">Historial de ordenes</a></li>
                    <li><a href="#">Lista de deseos</a></li>
                    <li><a href="#">Boletín</a></li>
                    <li><a href="#">Reembolsos</a></li>
                </ul>
            </div>
            <div class="newsletter">
                <p class="title-footer">Boletín informativo</p>
                <div class="content">
                    <p>Suscríbete a nuestros boletines ahora y mantente al día con nuevas colecciones y ofertas exclusivas.</p>
                    <input type="email" placeholder="Ingresa el correo aquí...">
                    <button>Suscríbete</button>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>Desarrollado por Luis Diaz &copy; <?= date('Y') ?></p>
            <img src="img/payment.png" alt="Pagos">
        </div>
    </div>
</footer>
<script>
function addToCart(productId) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', 1);

    fetch('api_cart.php?action=add', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            // Actualizar contador en el header
            const cartBadge = document.querySelector('.content-shopping-cart .number');
            if (cartBadge) {
                cartBadge.textContent = '(' + data.data.count + ')';
            }
            alert(data.message);
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(e => alert('Error: ' + e.message));
}
</script>
</body>
</html>
