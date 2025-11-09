<?php

namespace models;

class Basket
{
    private string $session_key = "tour_basket";

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION[$this->session_key])) {
            $_SESSION[$this->session_key] = [];
        }
    }


    public function addTour($tour_id, $tour_name, $tour_price, $number_of_people, $booking_date): void
    {
        $item = [
            'tour_id' => $tour_id,
            'tour_name' => $tour_name,
            'price' => $tour_price,
            'number_of_people' => $number_of_people,
            'booking_date' => $booking_date,
            'subtotal' => $tour_price * $number_of_people
        ];

        // Add to basket with unique key (tour_id + date)
        $key = $tour_id . '_' . $booking_date;
        $_SESSION[$this->session_key][$key] = $item;
    }

    public function getItemCount(): int
    {
        return count($_SESSION[$this->session_key] ?? []);
    }

    public function getTotal()
    {
        $total = 0;
        foreach ($this->getItems() as $item) {
            $total += $item["subtotal"];
        }
        return $total;
    }

    public function getItems()
    {
        return $_SESSION[$this->session_key] ?? [];
    }

    public function removeItem($key): void
    {
        if (isset($_SESSION[$this->session_key][$key])) {
            unset($_SESSION[$this->session_key][$key]);
        }
    }


    public function updateQuantity($key, $number_of_people): void
    {
        if (isset($_SESSION[$this->session_key][$key])) {
            $_SESSION[$this->session_key][$key]['number_of_people'] = $number_of_people;
            $_SESSION[$this->session_key][$key]['subtotal'] =
                $_SESSION[$this->session_key][$key]['price'] * $number_of_people;
        }
    }


    public function clear(): void
    {
        $_SESSION[$this->session_key] = [];
    }


    public function isEmpty(): bool
    {
        return empty($_SESSION[$this->session_key]);
    }
}