<?php
namespace models;

use mysqli;

class Booking
{
    private $connection;
    private $table = 'Booking';

    public $booking_id;
    public $tour_id;
    public $customer_name;
    public $customer_email;
    public $booking_date;
    public $number_of_people;
    public $total_price;
    public $created_at;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    // Get all bookings with tour info
    public function getAll()
    {
        $query = "SELECT b.*, t.name as tour_name 
                  FROM {$this->table} b 
                  LEFT JOIN Tour t ON b.tour_id = t.tour_id 
                  ORDER BY b.created_at DESC";

        $stmt = $this->connection->prepare($query);
        $stmt->execute();
        $result = $stmt->get_result();
        $bookings = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $bookings;
    }

    // Get booking by ID
    public function getById($id)
    {
        $query = "SELECT b.*, t.name as tour_name 
                  FROM {$this->table} b 
                  LEFT JOIN Tour t ON b.tour_id = t.tour_id 
                  WHERE b.booking_id = ?";

        $stmt = $this->connection->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $booking = $result->fetch_assoc();
        $stmt->close();
        return $booking;
    }

    // Create new booking
    public function create()
    {
        $query = "INSERT INTO {$this->table} 
                  (tour_id, customer_name, customer_email, booking_date, number_of_people, total_price) 
                  VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->connection->prepare($query);
        $stmt->bind_param(
            "isssid",
            $this->tour_id,
            $this->customer_name,
            $this->customer_email,
            $this->booking_date,
            $this->number_of_people,
            $this->total_price
        );
        $success = $stmt->execute();

        if ($success) {
            $this->booking_id = $this->connection->insert_id;
        }

        $stmt->close();
        return $success;
    }

    // Update booking
    public function update()
    {
        $query = "UPDATE {$this->table} 
                  SET tour_id = ?, customer_name = ?, customer_email = ?, 
                      booking_date = ?, number_of_people = ?, total_price = ? 
                  WHERE booking_id = ?";

        $stmt = $this->connection->prepare($query);
        $stmt->bind_param(
            "isssidi",
            $this->tour_id,
            $this->customer_name,
            $this->customer_email,
            $this->booking_date,
            $this->number_of_people,
            $this->total_price,
            $this->booking_id
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // Delete booking
    public function delete()
    {
        $stmt = $this->connection->prepare("DELETE FROM {$this->table} WHERE booking_id = ?");
        $stmt->bind_param("i", $this->booking_id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
}