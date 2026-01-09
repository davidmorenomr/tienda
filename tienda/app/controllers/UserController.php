<?php

require_once __DIR__ . '/../models/User.php';

class UserController
{
    /**
     * Verifica si el usuario actual es administrador
     */
    private static function requireAdmin()
    {
        session_start();
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header('Location: /tienda/public/login.php');
            exit;
        }
    }

    /**
     * Mostrar lista de usuarios
     */
    public static function index()
    {
        self::requireAdmin();

        $usuarios = User::getAll();

        include __DIR__ . '/../views/user/list.view.php';
    }

    /**
     * Mostrar formulario de creación
     */
    public static function createForm()
    {
        self::requireAdmin();
        include __DIR__ . '/../views/user/create.view.php';
    }

    /**
     * Crear usuario
     */
    public static function create()
    {
        self::requireAdmin();

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role     = $_POST['role'] ?? 'cliente';

        if ($username === '' || $password === '') {
            $error = "Todos los campos son obligatorios";
            include __DIR__ . '/../views/user/create.view.php';
            return;
        }

        if (User::findByUsername($username)) {
            $error = "El usuario ya existe";
            include __DIR__ . '/../views/user/create.view.php';
            return;
        }

        User::create($username, $password, $role);

        header('Location: usuarios.php');
        exit;
    }

    /**
     * Mostrar formulario de edición
     */
    public static function editForm()
    {
        self::requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        $usuario = User::findById($id);

        if (!$usuario) {
            die("Usuario no encontrado");
        }

        include __DIR__ . '/../views/user/edit.view.php';
    }

    /**
     * Actualizar usuario
     */
    public static function update()
    {
        self::requireAdmin();

        $id       = (int)($_POST['id'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? null;
        $role     = $_POST['role'] ?? 'cliente';

        if ($username === '') {
            $error = "El nombre de usuario no puede estar vacío";
            $usuario = User::findById($id);
            include __DIR__ . '/../views/user/edit.view.php';
            return;
        }

        User::update($id, $username, $password ?: null, $role);

        header('Location: usuarios.php');
        exit;
    }

    /**
     * Eliminar usuario
     */
    public static function delete()
    {
        self::requireAdmin();

        $id = (int)($_GET['id'] ?? 0);
        User::delete($id);

        header('Location: usuarios.php');
        exit;
    }
}
