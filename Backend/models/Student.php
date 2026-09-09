<?php

class Student
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /* =========================
       STUDENTS
       ========================= */

    public function getAll(): array
    {
        $stmt = $this->db->query("
            SELECT
                s.*,
                u.username,
                u.email
            FROM students s
            INNER JOIN users u
                ON s.user_id = u.user_id
            ORDER BY s.student_id DESC
        ");

        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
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

        return $student ?: null;
    }

    public function create(array $data): int
    {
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

        return (int) $this->db->lastInsertId();
    }

    public function update(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE students
            SET
                student_number = ?,
                first_name = ?,
                last_name = ?,
                date_of_birth = ?,
                gender = ?,
                phone = ?,
                address = ?,
                status = ?
            WHERE student_id = ?
        ");

        return $stmt->execute([
            $data["student_number"],
            $data["first_name"],
            $data["last_name"],
            $data["date_of_birth"],
            $data["gender"],
            $data["phone"],
            $data["address"] ?? null,
            $data["status"] ?? "Active",
            $id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM students
            WHERE student_id = ?
        ");

        return $stmt->execute([$id]);
    }


    /* =========================
       ENROLLMENTS
       ========================= */

    public function getEnrollments(
        int $studentId
    ): array {

        $stmt = $this->db->prepare("
            SELECT
                e.enrollment_id,
                e.student_id,
                e.class_id,
                e.enrollment_date,
                e.status,
                c.class_name,
                c.class_code,
                co.course_name,
                co.course_code
            FROM enrollments e

            INNER JOIN classes c
                ON e.class_id = c.class_id

            INNER JOIN courses co
                ON c.course_id = co.course_id

            WHERE e.student_id = ?

            ORDER BY e.enrollment_date DESC
        ");

        $stmt->execute([$studentId]);

        return $stmt->fetchAll();
    }

    public function createEnrollment(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO enrollments
            (
                student_id,
                class_id,
                status
            )
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $data["student_id"],
            $data["class_id"],
            $data["status"] ?? "Active"
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateEnrollment(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE enrollments
            SET status = ?
            WHERE enrollment_id = ?
        ");

        return $stmt->execute([
            $data["status"],
            $id
        ]);
    }

    public function deleteEnrollment(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM enrollments
            WHERE enrollment_id = ?
        ");

        return $stmt->execute([$id]);
    }


    /* =========================
       ATTENDANCE
       ========================= */

    public function getAttendance(
        int $studentId
    ): array {

        $stmt = $this->db->prepare("
            SELECT
                a.attendance_id,
                a.student_id,
                a.timetable_id,
                a.attendance_date,
                a.status,
                a.remarks,
                t.day_of_week,
                t.start_time,
                t.end_time,
                s.subject_name,
                c.class_name
            FROM attendance a

            INNER JOIN timetables t
                ON a.timetable_id = t.timetable_id

            LEFT JOIN subjects s
                ON t.subject_id = s.subject_id

            INNER JOIN classes c
                ON t.class_id = c.class_id

            WHERE a.student_id = ?

            ORDER BY
                a.attendance_date DESC,
                t.start_time DESC
        ");

        $stmt->execute([$studentId]);

        return $stmt->fetchAll();
    }

    public function createAttendance(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO attendance
            (
                student_id,
                timetable_id,
                attendance_date,
                status,
                remarks
            )
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["student_id"],
            $data["timetable_id"],
            $data["attendance_date"],
            $data["status"],
            $data["remarks"] ?? null
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateAttendance(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE attendance
            SET
                status = ?,
                remarks = ?
            WHERE attendance_id = ?
        ");

        return $stmt->execute([
            $data["status"],
            $data["remarks"] ?? null,
            $id
        ]);
    }

    public function deleteAttendance(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM attendance
            WHERE attendance_id = ?
        ");

        return $stmt->execute([$id]);
    }
}