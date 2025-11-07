<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/Database.php';
require_once __DIR__ . '/models/Tour.php';
require_once __DIR__ . '/models/Booking.php';
require_once __DIR__ . '/controllers/BookingController.php';

use controller\BookingController;

$controller = new BookingController();
$action = $_GET['action'] ?? 'form';

switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'form':
    default:
        $controller->showForm();
        break;
}