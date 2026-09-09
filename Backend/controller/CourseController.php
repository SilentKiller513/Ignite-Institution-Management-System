<?php

class CourseController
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
                c.course_id,
                c.course_name,
                c.course_code,
                c.description,
                c.duration,
                c.fee,
                c.status,
                cat.category_name
            FROM courses c
            LEFT JOIN categories cat
                ON c.category_id = cat.category_id
            ORDER BY c.course_id DESC
        ");

        echo json_encode([
            "success" => true,
            "data" => $stmt->fetchAll()
        ]);
    }


    public function create()
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $stmt = $this->db->prepare("
            INSERT INTO courses
            (
                category_id,
                course_name,
                course_code,
                description,
                duration,
                fee
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["category_id"] ?? null,
            $data["course_name"],
            $data["course_code"],
            $data["description"] ?? null,
            $data["duration"] ?? null,
            $data["fee"] ?? null
        ]);

        echo json_encode([
            "success" => true,
            "message" => "Course created successfully"
        ]);
    }


    public function update($id)
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $stmt = $this->db->prepare("
            UPDATE courses
            SET
                category_id = ?,
                course_name = ?,
                course_code = ?,
                description = ?,
                duration = ?,
                fee = ?,
                status = ?
            WHERE course_id = ?
        ");

        $stmt->execute([
            $data["category_id"],
            $data["course_name"],
            $data["course_code"],
            $data["description"],
            $data["duration"],
            $data["fee"],
            $data["status"],
            $id
        ]);

        echo json_encode([
            "success" => true,
            "message" => "Course updated successfully"
        ]);
    }


    public function delete($id)
    {
        $stmt = $this->db->prepare("
            DELETE FROM courses
            WHERE course_id = ?
        ");

        $stmt->execute([$id]);

        echo json_encode([
            "success" => true,
            "message" => "Course deleted successfully"
        ]);
    }
}