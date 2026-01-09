<?php

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/OrderItem.php';

class CartController
{
    private static function requireLogin()
    {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /tienda/public/login.php');
            exit;
        }
    }

    public static function add()
    {
        self::requireLogin();

        $id = (int)($_GET['id'] ?? 0);
        $producto = Product::findById($id);

        if (!$producto) {
            die("Producto no encontrado");
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = [
                'producto' => $producto,
                'cantidad' => 1
            ];
        } else {
            $_SESSION['cart'][$id]['cantidad']++;
        }

        header('Location: carrito.php');
        exit;
    }

    public static function view()
    {
        self::requireLogin();
        $carrito = $_SESSION['cart'] ?? [];
        include __DIR__ . '/../views/cart/cart.view.php';
    }

    public static function remove()
    {
        self::requireLogin();

        $id = (int)($_GET['id'] ?? 0);

        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }

        header('Location: carrito.php');
        exit;
    }

    public static function checkout()
    {
        self::requireLogin();

        $carrito = $_SESSION['cart'] ?? [];

        if (empty($carrito)) {
            die("El carrito está vacío");
        }

        $order_id = Order::create($_SESSION['user_id']);

        foreach ($carrito as $item) {
            OrderItem::addItem(
                $order_id,
                $item['producto']->id,
                $item['cantidad'],
                $item['producto']->precio
            );
        }

        unset($_SESSION['cart']);

        include __DIR__ . '/../views/cart/checkout.view.php';
    }
}
