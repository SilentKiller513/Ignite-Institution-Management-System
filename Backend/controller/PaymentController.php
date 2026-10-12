<?php

class PaymentController
{
    private Payment $model;

    public function __construct(
        Payment $model
    ) {
        $this->model = $model;
    }


    public function packages(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->model->getPackages()
        ]);
    }

    public function createPackage(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->model
                ->createPackage($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Fee package created successfully",
            "package_id" => $id
        ]);
    }

    public function updatePackage(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->model
            ->updatePackage($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Fee package updated successfully"
        ]);
    }

    public function deletePackage(
        int $id
    ): void {

        $this->model
            ->deletePackage($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Fee package deleted successfully"
        ]);
    }


    public function payments(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getPayments()
        ]);
    }

    public function studentPayments(
        int $studentId
    ): void {

        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getStudentPayments(
                        $studentId
                    )
        ]);
    }

    public function createPayment(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->model
                ->createPayment($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Payment created successfully",
            "payment_id" => $id
        ]);
    }

    public function updatePayment(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->model
            ->updatePayment($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Payment updated successfully"
        ]);
    }


    public function invoices(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getInvoices()
        ]);
    }

    public function createInvoice(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->model
                ->createInvoice($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Invoice created successfully",
            "invoice_id" => $id
        ]);
    }


    public function complaints(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getComplaints()
        ]);
    }

    public function studentComplaints(
        int $studentId
    ): void {

        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getStudentComplaints(
                        $studentId
                    )
        ]);
    }

    public function createComplaint(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->model
                ->createComplaint($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Complaint submitted successfully",
            "complaint_id" => $id
        ]);
    }

    public function respondComplaint(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->model->respondComplaint(
            $id,
            $data,
            (int) $_SESSION["user_id"]
        );

        echo json_encode([
            "success" => true,
            "message" =>
                "Complaint response saved successfully"
        ]);
    }
}