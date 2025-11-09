<?php

namespace controller;

require_once __DIR__ . '/../config/config.php';

use Exception;
use JetBrains\PhpStorm\NoReturn;
use models\Basket;
use models\Booking;
use models\Database;
use models\Tour;

class BasketController
{
    private Database $db;
    private Tour $tour;
    private Basket $basket;
    private Booking $booking;


    /**
     * @throws Exception
     */
    public function __construct()
    {
        $this->db = new Database();
        $connection = $this->db->connect();
        $this->tour = new Tour($connection);
        $this->basket = new Basket();
        $this->booking = new Booking($connection);
    }


    public function index(): void
    {
        $basketItems = $this->basket->getItems();
        $basketTotal = $this->basket->getTotal();
        $pageTitle = "Shopping basket";

        require_once __DIR__ . '/../views/public/basket.php';
    }


    #[NoReturn]
    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['add_to_basket'])) {
            redirect('/tours');
        }

        $tour_id = (int)($_POST['tour_id'] ?? 0);
        $number_of_people = (int)($_POST['number_of_people'] ?? 1);
        $booking_date = $_POST['booking_date'] ?? '';


        if ($tour_id <= 0 || $booking_date === '') {
            redirect('/tours?error=invalid_data');
        }


        $tour = $this->tour->getById($tour_id);
        if (!$tour) {
            redirect('/tours?error=tour_not_found');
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


    #[NoReturn]
    public function remove(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['remove_key'])) {
            redirect('/basket');
        }

        $key = $_POST['remove_key'];
        $this->basket->removeItem($key);

        redirect('/basket?success=removed');
    }


    #[NoReturn]
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['update_basket'])) {
            redirect('/basket');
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


    #[NoReturn]
    public function checkout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['checkout'])) {
            redirect('/basket');
        }

        if ($this->basket->isEmpty()) {
            redirect('/basket?error=empty_basket');
        }

        $customer_name = trim($_POST['customer_name'] ?? '');
        $customer_email = trim($_POST['customer_email'] ?? '');

        if ($customer_name === '' || $customer_email === '') {
            redirect('/basket?error=missing_info');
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