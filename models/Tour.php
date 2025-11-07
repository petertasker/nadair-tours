<?php
namespace models;

use mysqli;

class Tour
{
    private $connection;
    private $table = 'Tour';

    public $tour_id;
    public $name;
    public $price;
    public $description;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }


    public function getAll(): array
    {
        $stmt = $this->connection->prepare(
            "SELECT tour_id, name, price, description FROM {$this->table} ORDER BY tour_id DESC"
        );
        $stmt->execute();
        $result = $stmt->get_result();
        $tours = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $tours;
    }


    public function getById($id): bool|array|null
    {
        $stmt = $this->connection->prepare(
            "SELECT tour_id, name, price, description FROM {$this->table} WHERE tour_id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $tour = $result->fetch_assoc();
        $stmt->close();
        return $tour;
    }


    public function create(): bool
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO {$this->table} (name, price, description) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sds", $this->name, $this->price, $this->description);
        $success = $stmt->execute();

        if ($success) {
            $this->tour_id = $this->connection->insert_id;
        }

        $stmt->close();
        return $success;
    }


    public function update()
    {
        $stmt = $this->connection->prepare(
            "UPDATE {$this->table} SET name = ?, price = ?, description = ? WHERE tour_id = ?"
        );
        $stmt->bind_param("sdsi", $this->name, $this->price, $this->description, $this->tour_id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }


    public function delete(): bool
    {
        $stmt = $this->connection->prepare(
            "DELETE FROM {$this->table} WHERE tour_id = ?"
        );
        $stmt->bind_param("i", $this->tour_id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }


    public function exists($id): bool
    {
        $stmt = $this->connection->prepare(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE tour_id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['count'] > 0;
    }
}