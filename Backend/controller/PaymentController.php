<?php

use LDAP\Result;

    require_once __DIR__ . "/../models/payment.php";

    class PaymentController
    {
        private $payment;

        //create the database connection
        public function _construct($pdo)
        {
            $this->payment = new payment($pdo);
        }

        // GET/payments
        public function getAll()
        {
            $payments = $this->payment->getAll();

            echo json_encode([
                "success" => true,
                "data" => $payments
            ]);
        }

        // GET/payments/{id}
        public function getById($id)
        {
            $payment = $this->payment->getById($id);

            if (!$payment){
                http_response_code(404);

                echo json_encode([
                    "success" => false,
                    "message" => "Payment not found"
                ]);

                return;
            }

            echo json_encode([
                "success" => true,
                "data" => $payment
            ]);
        }

        // GET/payments/student/{studentId}
        public function getByStudent($studentId)
        {
            $payment = $this->payment->getByStudent($studentId);

            echo json_encode([
                "success" => true,
                "data" => $payment
            ]);
        }

        // POST/payments
        public function create()
        {
            $data = json_decode(file_get_contents("php://input"), true);

            if(
                empty($data["student_id"]) ||
                empty($data["amount"]) ||
                empty($data["payment_method"]) ||
                empty($data["payment_date"])
            ){
                http_response_code(400);

                echo json_encode([
                    "success" => false,
                    "message" => "Required fields are missing"
                ]);

                return;
            }

            if (!is_numeric($data["amount"]) || $data["amount"] <= 0){

                http_response_code(400);

                echo json_encode([
                    "success" => false,
                    "message" => "Invalid payment amount"
                ]);

                return;
            }

            $id = $this->payment->create($data);

            http_response_code(201);

            echo json_encode([
                "success" => true,
                "message" => "Payment created successfully",
                "payment_id" => $id
            ]);
        }

        // PUT/payments/{id}
        public function update($id)
        {
            $data = json_decode(file_get_contents("php://input"), true);

            if (
                empty($data["student_id"]) ||
                empty($data["amount"]) ||
                empty($data["payment_method"]) ||
                empty($data["payment_date"]) ||
                empty($data["status"])
            ){
                http_response_code(400);

                echo json_encode([
                    "success" => false,
                    "message" => "Required fields are missing"
                ]);

                return;
            }

            $result = $this->payment->update($id, $data);

            if (!$result) {
                http_response_code(404);

                echo json_encode([
                    "success" => false,
                    "messeage" => "Payment could not be updated"
                ]);

                return;
            }

            echo json_encode([
                "success" => true,
                "message" => "Payment updated successfully"
            ]);
        }

        // DELETE/payments/{id}
        public function delete($id)
        {
            $result = $this->payment->delete($id);

            if(!$result){
                http_response_code(404);

                echo  json_encode([
                    "success" => false,
                    "message" => "Payment not found"
                ]);

                return;
            }

            echo json_encode([
                "success" => true,
                "message" => "Payment deleted successfully"
            ]);
        }
    }