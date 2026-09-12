<?php

class StudentController
{
    private Student $studentModel;

    public function __construct(Student $studentModel)
    {
        $this->studentModel = $studentModel;
    }

    public function getAll(): void
    {
        $students = $this->studentModel->getAll();

        echo json_encode([
            "success" => true,
            "data" => $students
        ]);
    }

    public function getById(int $id): void
    {
        $student = $this->studentModel->getById($id);

        if (!$student) {

            http_response_code(404);

            echo json_encode([
                "success" => false,
                "message" => "Student not found"
            ]);

            return;
        }

        echo json_encode([
            "success" => true,
            "data" => $student
        ]);
    }

    public function create(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $required = [
            "user_id",
            "student_number",
            "first_name",
            "last_name",
            "date_of_birth",
            "gender",
            "phone"
        ];

        foreach ($required as $field) {

            if (!isset($data[$field]) || $data[$field] === "") {

                http_response_code(400);

                echo json_encode([
                    "success" => false,
                    "message" => "$field is required"
                ]);

                return;
            }
        }

        try {

            $id = $this->studentModel->create($data);

            echo json_encode([
                "success" => true,
                "message" =>
                    "Student created successfully",
                "student_id" => $id
            ]);

        } catch (PDOException $e) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" =>
                    "Unable to create student"
            ]);
        }
    }

    public function update(int $id): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        if (!$this->studentModel->getById($id)) {

            http_response_code(404);

            echo json_encode([
                "success" => false,
                "message" => "Student not found"
            ]);

            return;
        }

        $this->studentModel->update($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Student updated successfully"
        ]);
    }

    public function delete(int $id): void
    {
        if (!$this->studentModel->getById($id)) {

            http_response_code(404);

            echo json_encode([
                "success" => false,
                "message" => "Student not found"
            ]);

            return;
        }

        $this->studentModel->delete($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Student deleted successfully"
        ]);
    }


    public function getEnrollments(
        int $studentId
    ): void {

        echo json_encode([
            "success" => true,
            "data" =>
                $this->studentModel
                    ->getEnrollments($studentId)
        ]);
    }

    public function createEnrollment(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        try {

            $id =
                $this->studentModel
                    ->createEnrollment($data);

            echo json_encode([
                "success" => true,
                "message" =>
                    "Enrollment created successfully",
                "enrollment_id" => $id
            ]);

        } catch (PDOException $e) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" =>
                    "Enrollment already exists or is invalid"
            ]);
        }
    }

    public function updateEnrollment(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->studentModel
            ->updateEnrollment($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Enrollment updated successfully"
        ]);
    }

    public function deleteEnrollment(
        int $id
    ): void {

        $this->studentModel
            ->deleteEnrollment($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Enrollment deleted successfully"
        ]);
    }


    public function getAttendance(
        int $studentId
    ): void {

        echo json_encode([
            "success" => true,
            "data" =>
                $this->studentModel
                    ->getAttendance($studentId)
        ]);
    }

    public function createAttendance(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->studentModel
                ->createAttendance($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Attendance created successfully",
            "attendance_id" => $id
        ]);
    }

    public function updateAttendance(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->studentModel
            ->updateAttendance($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Attendance updated successfully"
        ]);
    }

    public function deleteAttendance(
        int $id
    ): void {

        $this->studentModel
            ->deleteAttendance($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Attendance deleted successfully"
        ]);
    }
}