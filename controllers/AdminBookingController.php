<?php

namespace controller;

use Exception;
use JetBrains\PhpStorm\NoReturn;
use models\Booking;
use models\Database;

require_once __DIR__ . '/../config/config.php';

class AdminBookingController
{
    private Database $db;
    private Booking $booking;

    /**
     * @throws Exception
     */
    public function __construct()
    {
        $this->db = new Database();
        $connection = $this->db->connect();
        $this->booking = new Booking($connection);
    }


    // Display all bookings (ADMIN VIEW ONLY)
    public function index(): void
    {
        $bookings = $this->booking->getAll();
        $pageTitle = "Manage Bookings";

        require_once __DIR__ . '/../views/admin/bookings.php';
    }


    // Delete booking (ADMIN ONLY)
    #[NoReturn]
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['delete_id'])) {
            $this->redirect('/admin.php?resource=bookings');
        }

        $id = (int)($_POST['delete_id'] ?? 0);

        if ($id > 0) {
            $this->booking->booking_id = $id;

            if ($this->booking->delete()) {
                $this->redirect('/admin.php?resource=bookings&success=deleted');
            } else {
                $this->redirect('/admin.php?resource=bookings&error=delete_failed');
            }
        } else {
            $this->redirect('/admin.php?resource=bookings&error=invalid_data');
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