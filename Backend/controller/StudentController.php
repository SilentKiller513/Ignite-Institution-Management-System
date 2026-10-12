<?php

class StudentController
{
    private Student $studentModel;
    private User $userModel;

    public function __construct(Student $studentModel, User $userModel)
    {
        $this->studentModel = $studentModel;
        $this->userModel = $userModel;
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

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Students can self-enroll, but only ever into THEIR OWN student
        // record — whatever student_id the request body sent is ignored
        // and overwritten with the one tied to the logged-in session, so
        // one student can't enroll (or spoof payment status for) another.
        if (($_SESSION["role_name"] ?? null) === "Student") {

            $studentId = $this->userModel->findStudentIdByUserId(
                (int) $_SESSION["user_id"]
            );

            if (!$studentId) {

                http_response_code(403);

                echo json_encode([
                    "success" => false,
                    "message" =>
                        "No student profile is linked to this account"
                ]);

                return;
            }

            $data["student_id"] = $studentId;
        }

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
                    "You're already enrolled in this class, or the class is invalid"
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


    public function classRoster(): void
    {
        $classId = (int) ($_GET["class_id"] ?? 0);

        echo json_encode([
            "success" => true,
            "data" =>
                $this->studentModel
                    ->getClassRoster($classId)
        ]);
    }

    public function allAttendance(): void
    {
        $classId =
            isset($_GET["class_id"]) && $_GET["class_id"] !== ""
                ? (int) $_GET["class_id"]
                : null;

        $date = $_GET["date"] ?? null;

        echo json_encode([
            "success" => true,
            "data" =>
                $this->studentModel
                    ->getAllAttendance($classId, $date)
        ]);
    }
}