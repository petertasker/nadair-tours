<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/Database.php';
require_once __DIR__ . '/models/Tour.php';
require_once __DIR__ . '/models/Booking.php';
require_once __DIR__ . '/controllers/TourController.php';
require_once __DIR__ . '/controllers/AdminBookingController.php';

use controller\AdminBookingController;
use controller\TourController;

// TODO: Add authentication check here
// if (!isAdmin()) { redirect to login; }

$resource = $_GET['resource'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

switch ($resource) {
    case 'tours':
        $controller = new TourController();
        switch ($action) {
            case 'create':
                $controller->create();
            case 'update':
                $controller->update();
            case 'delete':
                $controller->delete();
            case 'index':
            default:
                $controller->index();
                break;
        }
        break;

    case 'bookings':
        $controller = new AdminBookingController();
        switch ($action) {
            case 'delete':
                $controller->delete();
            case 'index':
            default:
                $controller->index();
                break;
        }
        break;

    case 'dashboard':
    default:
        require_once __DIR__ . '/views/admin/dashboard.php';
        break;
}