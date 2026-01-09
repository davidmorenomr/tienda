<?php
require_once __DIR__ . '/../app/controllers/UserController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    UserController::update();
} else {
    UserController::editForm();
}
