<?php
namespace controller;

use models\Database;
use models\Booking;
use models\Tour;

class BookingController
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


    public function showForm()
    {
        $tours = $this->tour->getAll();
        $tour_id = $_GET['tour_id'] ?? null;
        $selectedTour = null;

        if ($tour_id) {
            $selectedTour = $this->tour->getById($tour_id);
        }

        $pageTitle = "Book a Tour";
        require_once __DIR__ . '/../views/public/booking-form.php';
    }


    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['book'])) {
            $this->redirect('/booking.php');
            return;
        }

        $tour_id = (int)($_POST['tour_id'] ?? 0);
        $customer_name = trim($_POST['customer_name'] ?? '');
        $customer_email = trim($_POST['customer_email'] ?? '');
        $booking_date = $_POST['booking_date'] ?? '';
        $number_of_people = (int)($_POST['number_of_people'] ?? 1);


        if ($tour_id <= 0 || $customer_name === '' || $customer_email === '' || $booking_date === '') {
            $this->redirect('/booking.php?error=invalid_data');
            return;
        }


        $tour = $this->tour->getById($tour_id);
        if (!$tour) {
            $this->redirect('/booking.php?error=tour_not_found');
            return;
        }

        $total_price = $tour['price'] * $number_of_people;


        $this->booking->tour_id = $tour_id;
        $this->booking->customer_name = $customer_name;
        $this->booking->customer_email = $customer_email;
        $this->booking->booking_date = $booking_date;
        $this->booking->number_of_people = $number_of_people;
        $this->booking->total_price = $total_price;

        if ($this->booking->create()) {
            $this->redirect('/booking.php?success=created&booking_id=' . $this->booking->booking_id);
        } else {
            $this->redirect('/booking.php?error=create_failed');
        }
    }

    private function redirect($url)
    {
        header("Location: /~gvb23154" . $url);
        exit;
    }

    public function __destruct()
    {
        $this->db->close();
    }
}