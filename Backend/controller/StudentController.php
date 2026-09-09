<?php

class StudentController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }


    public function getAll()
    {
        $stmt = $this->db->query("
            SELECT
                s.student_id,
                s.student_number,
                s.first_name,
                s.last_name,
                s.date_of_birth,
                s.gender,
                s.phone,
                s.address,
                s.registration_date,
                s.status,
                u.username,
                u.email
            FROM students s
            INNER JOIN users u
                ON s.user_id = u.user_id
            ORDER BY s.student_id DESC
        ");

        echo json_encode([
            "success" => true,
            "data" => $stmt->fetchAll()
        ]);
    }


    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT
                s.*,
                u.username,
                u.email
            FROM students s
            INNER JOIN users u
                ON s.user_id = u.user_id
            WHERE s.student_id = ?
        ");

        $stmt->execute([$id]);

        $student = $stmt->fetch();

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


    public function create()
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $stmt = $this->db->prepare("
            INSERT INTO students
            (
                user_id,
                student_number,
                first_name,
                last_name,
                date_of_birth,
                gender,
                phone,
                address
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["user_id"],
            $data["student_number"],
            $data["first_name"],
            $data["last_name"],
            $data["date_of_birth"],
            $data["gender"],
            $data["phone"],
            $data["address"] ?? null
        ]);

        echo json_encode([
            "success" => true,
            "message" => "Student created successfully",
            "student_id" => $this->db->lastInsertId()
        ]);
    }


    public function update($id)
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $stmt = $this->db->prepare("
            UPDATE students
            SET
                first_name = ?,
                last_name = ?,
                date_of_birth = ?,
                gender = ?,
                phone = ?,
                address = ?,
                status = ?
            WHERE student_id = ?
        ");

        $stmt->execute([
            $data["first_name"],
            $data["last_name"],
            $data["date_of_birth"],
            $data["gender"],
            $data["phone"],
            $data["address"] ?? null,
            $data["status"],
            $id
        ]);

        echo json_encode([
            "success" => true,
            "message" => "Student updated successfully"
        ]);
    }


    public function delete($id)
    {
        $stmt = $this->db->prepare("
            DELETE FROM students
            WHERE student_id = ?
        ");

        $stmt->execute([$id]);

        echo json_encode([
            "success" => true,
            "message" => "Student deleted successfully"
        ]);
    }
}