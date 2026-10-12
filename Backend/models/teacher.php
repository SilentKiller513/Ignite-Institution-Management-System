<?php

class Teacher
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }


    /* =========================
       TEACHERS
       ========================= */

    public function getAll(): array
    {
        $stmt = $this->db->query("
            SELECT
                t.*,
                u.username,
                u.email AS user_email
            FROM teachers t
            INNER JOIN users u
                ON t.user_id = u.user_id
            ORDER BY t.teacher_id
        ");

        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                t.*,
                u.username,
                u.email AS user_email
            FROM teachers t
            INNER JOIN users u
                ON t.user_id = u.user_id
            WHERE t.teacher_id = ?
        ");

        $stmt->execute([$id]);

        $result = $stmt->fetch();

        return $result ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO teachers
            (
                user_id,
                employee_number,
                first_name,
                last_name,
                specialization,
                phone,
                email
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["user_id"],
            $data["employee_number"],
            $data["first_name"],
            $data["last_name"],
            $data["specialization"] ?? null,
            $data["phone"] ?? null,
            $data["email"] ?? null
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE teachers
            SET
                employee_number = ?,
                first_name = ?,
                last_name = ?,
                specialization = ?,
                phone = ?,
                email = ?,
                status = ?
            WHERE teacher_id = ?
        ");

        return $stmt->execute([
            $data["employee_number"],
            $data["first_name"],
            $data["last_name"],
            $data["specialization"] ?? null,
            $data["phone"] ?? null,
            $data["email"] ?? null,
            $data["status"] ?? "Active",
            $id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM teachers
            WHERE teacher_id = ?
        ");

        return $stmt->execute([$id]);
    }


    /* =========================
       SUBJECTS
       ========================= */

    public function getSubjects(): array
    {
        $stmt = $this->db->query("
            SELECT *
            FROM subjects
            ORDER BY subject_id DESC
        ");

        return $stmt->fetchAll();
    }

    public function createSubject(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO subjects
            (
                subject_name,
                subject_code,
                description
            )
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $data["subject_name"],
            $data["subject_code"],
            $data["description"] ?? null
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateSubject(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE subjects
            SET
                subject_name = ?,
                subject_code = ?,
                description = ?,
                status = ?
            WHERE subject_id = ?
        ");

        return $stmt->execute([
            $data["subject_name"],
            $data["subject_code"],
            $data["description"] ?? null,
            $data["status"] ?? 1,
            $id
        ]);
    }

    public function deleteSubject(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM subjects
            WHERE subject_id = ?
        ");

        return $stmt->execute([$id]);
    }


    /* =========================
       CLASSROOMS
       ========================= */

    public function getClassrooms(): array
    {
        $stmt = $this->db->query("
            SELECT *
            FROM classrooms
            ORDER BY classroom_id DESC
        ");

        return $stmt->fetchAll();
    }

    public function createClassroom(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO classrooms
            (
                room_name,
                capacity,
                location
            )
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $data["room_name"],
            $data["capacity"] ?? null,
            $data["location"] ?? null
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateClassroom(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE classrooms
            SET
                room_name = ?,
                capacity = ?,
                location = ?,
                status = ?
            WHERE classroom_id = ?
        ");

        return $stmt->execute([
            $data["room_name"],
            $data["capacity"] ?? null,
            $data["location"] ?? null,
            $data["status"] ?? "Available",
            $id
        ]);
    }

    public function deleteClassroom(
        int $id
    ): bool {

        $stmt = $this->db->prepare("
            DELETE FROM classrooms
            WHERE classroom_id = ?
        ");

        return $stmt->execute([$id]);
    }


    /* =========================
       CLASSES
       ========================= */

    public function getClasses(): array
    {
        $stmt = $this->db->query("
            SELECT
                c.*,
                co.course_name,
                co.course_code,
                CONCAT(
                    t.first_name,
                    ' ',
                    t.last_name
                ) AS teacher_name,
                cr.room_name

            FROM classes c

            INNER JOIN courses co
                ON c.course_id = co.course_id

            INNER JOIN teachers t
                ON c.teacher_id = t.teacher_id

            LEFT JOIN classrooms cr
                ON c.classroom_id = cr.classroom_id

            ORDER BY c.class_id DESC
        ");

        return $stmt->fetchAll();
    }

    public function createClass(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO classes
            (
                course_id,
                teacher_id,
                classroom_id,
                class_name,
                class_code,
                start_date,
                end_date,
                capacity
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["course_id"],
            $data["teacher_id"],
            $data["classroom_id"] ?? null,
            $data["class_name"],
            $data["class_code"],
            $data["start_date"] ?? null,
            $data["end_date"] ?? null,
            $data["capacity"] ?? null
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateClass(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE classes
            SET
                course_id = ?,
                teacher_id = ?,
                classroom_id = ?,
                class_name = ?,
                class_code = ?,
                start_date = ?,
                end_date = ?,
                capacity = ?,
                status = ?
            WHERE class_id = ?
        ");

        return $stmt->execute([
            $data["course_id"],
            $data["teacher_id"],
            $data["classroom_id"] ?? null,
            $data["class_name"],
            $data["class_code"],
            $data["start_date"] ?? null,
            $data["end_date"] ?? null,
            $data["capacity"] ?? null,
            $data["status"] ?? "Active",
            $id
        ]);
    }

    public function deleteClass(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM classes
            WHERE class_id = ?
        ");

        return $stmt->execute([$id]);
    }


    /* =========================
       TIMETABLE
       ========================= */

    public function getTimetable(): array
    {
        $stmt = $this->db->query("
            SELECT
                tt.timetable_id,
                tt.class_id,
                tt.subject_id,
                tt.teacher_id,
                tt.classroom_id,
                tt.day_of_week,
                tt.start_time,
                tt.end_time,
                tt.status,

                c.class_name,
                s.subject_name,

                CONCAT(
                    t.first_name,
                    ' ',
                    t.last_name
                ) AS teacher_name,

                cr.room_name

            FROM timetables tt

            INNER JOIN classes c
                ON tt.class_id = c.class_id

            LEFT JOIN subjects s
                ON tt.subject_id = s.subject_id

            INNER JOIN teachers t
                ON tt.teacher_id = t.teacher_id

            LEFT JOIN classrooms cr
                ON tt.classroom_id = cr.classroom_id

            ORDER BY
                FIELD(
                    tt.day_of_week,
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                    'Friday',
                    'Saturday',
                    'Sunday'
                ),
                tt.start_time
        ");

        return $stmt->fetchAll();
    }

    public function createTimetable(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO timetables
            (
                class_id,
                subject_id,
                teacher_id,
                classroom_id,
                day_of_week,
                start_time,
                end_time
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["class_id"],
            $data["subject_id"] ?? null,
            $data["teacher_id"],
            $data["classroom_id"] ?? null,
            $data["day_of_week"],
            $data["start_time"],
            $data["end_time"]
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateTimetable(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE timetables
            SET
                class_id = ?,
                subject_id = ?,
                teacher_id = ?,
                classroom_id = ?,
                day_of_week = ?,
                start_time = ?,
                end_time = ?,
                status = ?
            WHERE timetable_id = ?
        ");

        return $stmt->execute([
            $data["class_id"],
            $data["subject_id"] ?? null,
            $data["teacher_id"],
            $data["classroom_id"] ?? null,
            $data["day_of_week"],
            $data["start_time"],
            $data["end_time"],
            $data["status"] ?? "Active",
            $id
        ]);
    }

    public function deleteTimetable(
        int $id
    ): bool {

        $stmt = $this->db->prepare("
            DELETE FROM timetables
            WHERE timetable_id = ?
        ");

        return $stmt->execute([$id]);
    }
}