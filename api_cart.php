<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/Cart.php';

header('Content-Type: application/json');

$cart = new Cart($pdo);
$action = $_GET['action'] ?? '';

$response = ['success' => false, 'message' => '', 'data' => null];

try {
    switch ($action) {
        case 'add':
            $productId = (int)($_POST['product_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 1);

            if ($productId <= 0 || $quantity <= 0) {
                throw new Exception('Datos inválidos.');
            }

            if ($cart->add($productId, $quantity)) {
                $response['success'] = true;
                $response['message'] = 'Producto agregado al carrito.';
                $response['data'] = ['count' => $cart->getCount(), 'total' => $cart->getTotal()];
            } else {
                throw new Exception('Producto no encontrado.');
            }
            break;

        case 'remove':
            $productId = (int)($_POST['product_id'] ?? 0);

            if ($productId <= 0) {
                throw new Exception('Datos inválidos.');
            }

            if ($cart->remove($productId)) {
                $response['success'] = true;
                $response['message'] = 'Producto eliminado del carrito.';
                $response['data'] = ['count' => $cart->getCount(), 'total' => $cart->getTotal()];
            } else {
                throw new Exception('Producto no encontrado en carrito.');
            }
            break;

        case 'update':
            $productId = (int)($_POST['product_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 0);

            if ($productId <= 0) {
                throw new Exception('Datos inválidos.');
            }

            if ($cart->update($productId, $quantity)) {
                $response['success'] = true;
                $response['message'] = 'Carrito actualizado.';
                $response['data'] = ['count' => $cart->getCount(), 'total' => $cart->getTotal()];
            } else {
                throw new Exception('Producto no encontrado en carrito.');
            }
            break;

        case 'get':
            $response['success'] = true;
            $response['data'] = [
                'items' => $cart->getItems(),
                'count' => $cart->getCount(),
                'total' => $cart->getTotal(),
            ];
            break;

        default:
            throw new Exception('Acción no válida.');
    }
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
