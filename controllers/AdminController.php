<?php
namespace controller;

use models\Database;
use models\Tour;

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Tour.php';
require_once __DIR__ . '/../config/config.php';


class AdminController {
    public function index(): void
    {
        $database = new Database();
        $connection = $database->connect();

        $tourRepo = new Tour($connection);

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            if (isset($_POST["delete_id"])) {
                $tourRepo->delete();
                header("Location: " . $_SERVER["PHP_SELF"]);
                exit;
            }

            if (isset($_POST["save"])) {
                $id = (int)$_POST["tour_id"];
                $name = trim($_POST["name"] ?? '');
                $price = (float)($_POST["price"] ?? 0);
                $desc = trim($_POST["description"] ?? '');
                if ($name && $price > 0) {
                    $tourRepo->update($id, $name, $price, $desc);
                }
                header("Location: " . $_SERVER["PHP_SELF"]);
                exit;
            }

            if (isset($_POST["add"])) {
                $name = trim($_POST["name"] ?? '');
                $price = (float)($_POST["price"] ?? 0);
                $desc = trim($_POST["description"] ?? '');
                if ($name && $price > 0) {
                    $tourRepo->create();
                }
                header("Location: " . $_SERVER["PHP_SELF"]);
                exit;
            }
        }

        $tours = $tourRepo->getAll();
        $database->close();

        require_once __DIR__ . '/../views/admin-view.php';
    }
}
