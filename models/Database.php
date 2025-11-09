<?php

namespace models;

use Exception;
use mysqli;
use mysqli_sql_exception;

class Database
{
    private string $serverName;
    private string $userName;
    private string $databaseName;
    private string $password;
    private ?mysqli $connection = null;

    /**
     * @throws Exception
     */
    public function __construct()
    {
        // Load database credentials from config file
        $configFile = __DIR__ . '/../config/database.php';

        if (!file_exists($configFile)) {
            throw new Exception("Database config file not found. Please copy config/database.example.php to config/database.php and update credentials.");
        }

        $config = require $configFile;

        $this->serverName = $config['host'];
        $this->userName = $config['username'];
        $this->password = $config['password'];
        $this->databaseName = $config['database'];
    }

    /**
     * @throws Exception
     */
    public function connect(): ?mysqli
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->connection = new mysqli(
                $this->serverName,
                $this->userName,
                $this->password,
                $this->databaseName
            );

            $this->connection->set_charset("utf8mb4");
            return $this->connection;

        } catch (mysqli_sql_exception $e) {
            error_log("Database connection failed: " . $e->getMessage());
            throw new Exception("Database connection failed");
        }
    }


    public function __destruct()
    {
        $this->close();
    }

    public function close(): void
    {
        if ($this->connection !== null) {
            $this->connection->close();
            $this->connection = null;
        }
    }
}