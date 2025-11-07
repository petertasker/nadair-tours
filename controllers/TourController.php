<?php
namespace controller;

use JetBrains\PhpStorm\NoReturn;
use models\Database;
use models\Tour;

require_once __DIR__ . '/../config/config.php';

class TourController
{
    private $db;
    private $tour;

    public function __construct()
    {
        $this->db = new Database();
        $this->tour = new Tour($this->db->connect());
    }

    // PUBLIC: Display tours for customers
    public function publicIndex()
    {
        $tours = $this->tour->getAll();
        $pageTitle = "Available Tours";

        require_once __DIR__ . '/../views/public/tours.php';
    }

    // ADMIN: Display tours management page
    public function index()
    {
        $tours = $this->tour->getAll();
        $pageTitle = "Manage Tours";

        require_once __DIR__ . '/../views/admin/tours.php';
    }

    // Handle tour creation
    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['add'])) {
            $this->redirect('/admin.php?resource=tours');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $description = trim($_POST['description'] ?? '');

        if ($name !== '' && $price > 0) {
            $this->tour->name = $name;
            $this->tour->price = $price;
            $this->tour->description = $description;

            if ($this->tour->create()) {
                $this->redirect('/admin.php?resource=tours&success=created');
            } else {
                $this->redirect('/admin.php?resource=tours&error=create_failed');
            }
        } else {
            $this->redirect('/admin.php?resource=tours&error=invalid_data');
        }
    }

    // Handle tour update
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['save'])) {
            $this->redirect('/admin.php?resource=tours');
            return;
        }

        $id = (int)($_POST['tour_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $description = trim($_POST['description'] ?? '');

        if ($id > 0 && $name !== '' && $price > 0) {
            $this->tour->tour_id = $id;
            $this->tour->name = $name;
            $this->tour->price = $price;
            $this->tour->description = $description;

            if ($this->tour->update()) {
                $this->redirect('/admin.php?resource=tours&success=updated');
            } else {
                $this->redirect('/admin.php?resource=tours&error=update_failed');
            }
        } else {
            $this->redirect('/admin.php?resource=tours&error=invalid_data');
        }
    }

    // Handle tour deletion
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['delete_id'])) {
            $this->redirect('/admin.php?resource=tours');
            return;
        }

        $id = (int)($_POST['delete_id'] ?? 0);

        if ($id > 0) {
            $this->tour->tour_id = $id;

            if ($this->tour->delete()) {
                $this->redirect('/admin.php?resource=tours&success=deleted');
            } else {
                $this->redirect('/admin.php?resource=tours&error=delete_failed');
            }
        } else {
            $this->redirect('/admin.php?resource=tours&error=invalid_data');
        }
    }

    #[NoReturn]
    private function redirect($url): void
    {
        redirect($url);
    }

    public function __destruct()
    {
        $this->db->close();
    }
}