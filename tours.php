<?php

require_once __DIR__ . '/models/Database.php';
require_once __DIR__ . '/models/Tour.php';
require_once __DIR__ . '/controllers/TourController.php';

use controller\TourController;

$controller = new TourController();
$controller->publicIndex();