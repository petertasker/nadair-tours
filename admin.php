<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/Database.php';
require_once __DIR__ . '/models/Tour.php';
require_once __DIR__ . '/models/Booking.php';
require_once __DIR__ . '/controllers/TourController.php';
require_once __DIR__ . '/controllers/AdminBookingController.php';

use controller\TourController;
use controller\AdminBookingController;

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
                break;
            case 'update':
                $controller->update();
                break;
            case 'delete':
                $controller->delete();
                break;
            case 'index':
            default:
                $controller->index();
                break;
        }
        break;

    case 'bookings':
        $controller = new AdminBookingController();
        switch ($action) {
            case 'update_status':
                $controller->updateStatus();
                break;
            case 'delete':
                $controller->delete();
                break;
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