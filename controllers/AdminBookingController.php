<?php
namespace controller;

use JetBrains\PhpStorm\NoReturn;
use models\Database;
use models\Booking;
use models\Tour;

require_once __DIR__ . '/../config/config.php';

class AdminBookingController
{
    private $db;
    private $booking;
    private $tour;

    public function __construct()
    {
        $this->db = new Database();
        $connection = $this->db->connect();
        $this->booking = new Booking($connection);
        $this->tour = new Tour($connection);
    }

    // Display all bookings (ADMIN VIEW ONLY)
    public function index()
    {
        $bookings = $this->booking->getAll();
        $pageTitle = "Manage Bookings";

        require_once __DIR__ . '/../views/admin/bookings.php';
    }

    // Update booking status (ADMIN ONLY)
    public function updateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['update_status'])) {
            $this->redirect('/admin.php?resource=bookings');
            return;
        }

        $booking_id = (int)($_POST['booking_id'] ?? 0);
        $status = $_POST['status'] ?? '';

        if ($booking_id > 0 && in_array($status, ['pending', 'confirmed', 'cancelled'])) {
            // Get existing booking
            $existingBooking = $this->booking->getById($booking_id);

            if ($existingBooking) {
                // Update only the status
                $this->booking->booking_id = $booking_id;
                $this->booking->tour_id = $existingBooking['tour_id'];
                $this->booking->customer_name = $existingBooking['customer_name'];
                $this->booking->customer_email = $existingBooking['customer_email'];
                $this->booking->booking_date = $existingBooking['booking_date'];
                $this->booking->number_of_people = $existingBooking['number_of_people'];
                $this->booking->total_price = $existingBooking['total_price'];
                $this->booking->status = $status;

                if ($this->booking->update()) {
                    $this->redirect('/admin.php?resource=bookings&success=status_updated');
                } else {
                    $this->redirect('/admin.php?resource=bookings&error=update_failed');
                }
            }
        } else {
            $this->redirect('/admin.php?resource=bookings&error=invalid_data');
        }
    }

    // Delete booking (ADMIN ONLY)
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['delete_id'])) {
            $this->redirect('/admin.php?resource=bookings');
            return;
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