<?php

    class Database
    {
        private $host="db";
        private $dbname="ignite";
        private $username="ignite_user";
        private $password="ignite_password";
        
        public function connect()
        {
            try{
                $pdo = new PDO(
                    "mysql:host={$this->host};dbname:{$this->dbname};charset=utf8mb4",
                    $this->username,
                    $this->password
                );

                $pdo->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );

                $pdo->setAttribute(
                    PDO::ATTR_DEFAULT_FETCH_MODE,
                    PDO::FETCH_ASSOC
                );

                return $pdo;

            } catch (PDOException $e) {
                http_response_code(500);

                echo json_encode([
                    "success" => false,
                    "message" => "Database connection failed"
                ]);
                exit;
            }
        }
    }