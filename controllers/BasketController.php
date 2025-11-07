<?php
namespace controller;

require_once __DIR__ . '/../config/config.php';

use models\Database;
use models\Tour;
use models\Basket;
use models\Booking;

class BasketController
{
    private $db;
    private $tour;
    private $basket;
    private $booking;


    public function __construct()
    {
        $this->db = new Database();
        $connection = $this->db->connect();
        $this->tour = new Tour($connection);
        $this->basket = new Basket();
        $this->booking = new Booking($connection);
    }


    public function index()
    {
        $basketItems = $this->basket->getItems();
        $basketTotal = $this->basket->getTotal();
        $pageTitle = "Shopping basket";

        require_once __DIR__ . '/../views/public/basket.php';
    }


    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['add_to_basket'])) {
            redirect('/tours');
            return;
        }

        $tour_id = (int)($_POST['tour_id'] ?? 0);
        $number_of_people = (int)($_POST['number_of_people'] ?? 1);
        $booking_date = $_POST['booking_date'] ?? '';


        if ($tour_id <= 0 || $booking_date === '') {
            redirect('/tours?error=invalid_data');
            return;
        }


        $tour = $this->tour->getById($tour_id);
        if (!$tour) {
            redirect('/tours?error=tour_not_found');
            return;
        }


        $this->basket->addTour(
            $tour['tour_id'],
            $tour['name'],
            $tour['price'],
            $number_of_people,
            $booking_date
        );

        redirect('/basket?success=added');
    }


    public function remove()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['remove_key'])) {
            redirect('/basket');
            return;
        }

        $key = $_POST['remove_key'];
        $this->basket->removeItem($key);

        redirect('/basket?success=removed');
    }


    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['update_basket'])) {
            redirect('/basket');
            return;
        }

        $quantities = $_POST['quantity'] ?? [];

        foreach ($quantities as $key => $qty) {
            $qty = (int)$qty;
            if ($qty > 0) {
                $this->basket->updateQuantity($key, $qty);
            }
        }

        redirect('/basket?success=updated');
    }


    public function checkout()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['checkout'])) {
            redirect('/basket');
            return;
        }

        if ($this->basket->isEmpty()) {
            redirect('/basket?error=empty_basket');
            return;
        }

        $customer_name = trim($_POST['customer_name'] ?? '');
        $customer_email = trim($_POST['customer_email'] ?? '');

        if ($customer_name === '' || $customer_email === '') {
            redirect('/basket?error=missing_info');
            return;
        }

        // Create bookings for each basket item
        $bookingIds = [];
        foreach ($this->basket->getItems() as $item) {
            $this->booking->tour_id = $item['tour_id'];
            $this->booking->customer_name = $customer_name;
            $this->booking->customer_email = $customer_email;
            $this->booking->booking_date = $item['booking_date'];
            $this->booking->number_of_people = $item['number_of_people'];
            $this->booking->total_price = $item['subtotal'];

            if ($this->booking->create()) {
                $bookingIds[] = $this->booking->booking_id;
            }
        }

        // Clear basket after successful checkout
        $this->basket->clear();

        redirect('/basket?success=checkout&bookings=' . implode(',', $bookingIds));
    }

    public function __destruct()
    {
        $this->db->close();
    }
}