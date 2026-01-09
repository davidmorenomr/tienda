<?php
require_once __DIR__ . '/../app/controllers/ProductController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    ProductController::update();
} else {
    ProductController::editForm();
}
