<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/Database.php';
require_once __DIR__ . '/models/Tour.php';
require_once __DIR__ . '/models/Booking.php';
require_once __DIR__ . '/models/Basket.php';
require_once __DIR__ . '/controllers/BasketController.php';

use controller\BasketController;

$controller = new BasketController();
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'add':
        $controller->add();
        break;
    case 'remove':
        $controller->remove();
        break;
    case 'update':
        $controller->update();
        break;
    case 'checkout':
        $controller->checkout();
        break;
    case 'index':
    default:
        $controller->index();
        break;
}