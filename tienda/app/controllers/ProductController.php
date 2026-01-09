<?php

require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    private static function requireAdmin()
    {
        session_start();
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header('Location: /tienda/public/login.php');
            exit;
        }
    }

    public static function index()
    {
        self::requireAdmin();
        $productos = Product::getAll();
        include __DIR__ . '/../views/product/list.view.php';
    }

    public static function createForm()
    {
        self::requireAdmin();
        include __DIR__ . '/../views/product/form.view.php';
    }

    public static function create()
    {
        self::requireAdmin();

        $nombre = trim($_POST['nombre'] ?? '');
        $precio = (float)($_POST['precio'] ?? 0);
        $descripcion = trim($_POST['descripcion'] ?? '');
        $imagen = trim($_POST['imagen'] ?? '');

        if ($nombre === '' || $precio <= 0) {
            $error = "Nombre y precio son obligatorios";
            include __DIR__ . '/../views/product/form.view.php';
            return;
        }

        Product::create($nombre, $precio, $descripcion, $imagen);

        header('Location: productos_admin.php');
        exit;
    }

    public static function editForm()
    {
        self::requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        $producto = Product::findById($id);

        if (!$producto) {
            die("Producto no encontrado");
        }

        include __DIR__ . '/../views/product/form.view.php';
    }

    public static function update()
    {
        self::requireAdmin();

        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $precio = (float)($_POST['precio'] ?? 0);
        $descripcion = trim($_POST['descripcion'] ?? '');
        $imagen = trim($_POST['imagen'] ?? '');

        if ($nombre === '' || $precio <= 0) {
            $error = "Nombre y precio son obligatorios";
            $producto = Product::findById($id);
            include __DIR__ . '/../views/product/form.view.php';
            return;
        }

        Product::update($id, $nombre, $precio, $descripcion, $imagen);

        header('Location: productos_admin.php');
        exit;
    }

    public static function delete()
    {
        self::requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        Product::delete($id);

        header('Location: productos_admin.php');
        exit;
    }
}
