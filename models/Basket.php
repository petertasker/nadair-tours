<?php

namespace models;

class Basket
{
    private $session_key = "tour_basket";

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE)
        {
            session_start();
        }

        if (!isset($_SESSION[$this->session_key]))
        {
            $_SESSION[$this->session_key] = [];
        }
    }


    public function addTour($tour_id, $tour_name, $tour_price, $number_of_people, $booking_date)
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


    public function getItems()
    {
        return $_SESSION[$this->session_key] ?? [];
    }


    public function getItemCount()
    {
        return count($_SESSION[$this->session_key] ?? []);
    }


    public function getTotal()
    {
        $total = 0;
        foreach ($this->getItems() as $item)
        {
            $total += $item["subtotal"];
        }
        return $total;
    }

    public function removeItem($key)
    {
        if (isset($_SESSION[$this->session_key][$key])) {
            unset($_SESSION[$this->session_key][$key]);
        }
    }


    public function updateQuantity($key, $number_of_people)
    {
        if (isset($_SESSION[$this->session_key][$key])) {
            $_SESSION[$this->session_key][$key]['number_of_people'] = $number_of_people;
            $_SESSION[$this->session_key][$key]['subtotal'] =
                $_SESSION[$this->session_key][$key]['price'] * $number_of_people;
        }
    }


    public function clear()
    {
        $_SESSION[$this->session_key] = [];
    }


    public function isEmpty()
    {
        return empty($_SESSION[$this->session_key]);
    }
}