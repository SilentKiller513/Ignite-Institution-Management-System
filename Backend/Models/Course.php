<?php

class Course
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }


    /* =========================
       CATEGORIES
       ========================= */

    public function getCategories(): array
    {
        $stmt = $this->db->query("
            SELECT *
            FROM categories
            ORDER BY category_id
        ");

        return $stmt->fetchAll();
    }

    public function createCategory(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO categories
            (
                category_name,
                description
            )
            VALUES (?, ?)
        ");

        $stmt->execute([
            $data["category_name"],
            $data["description"] ?? null
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateCategory(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE categories
            SET
                category_name = ?,
                description = ?
            WHERE category_id = ?
        ");

        return $stmt->execute([
            $data["category_name"],
            $data["description"] ?? null,
            $id
        ]);
    }

    public function deleteCategory(
        int $id
    ): bool {

        $stmt = $this->db->prepare("
            DELETE FROM categories
            WHERE category_id = ?
        ");

        return $stmt->execute([$id]);
    }


    /* =========================
       COURSES
       ========================= */

    public function getCourses(): array
    {
        $stmt = $this->db->query("
            SELECT
                c.*,
                cat.category_name
            FROM courses c
            LEFT JOIN categories cat
                ON c.category_id = cat.category_id
            ORDER BY c.course_id DESC
        ");

        return $stmt->fetchAll();
    }

    public function getCourse(
        int $id
    ): ?array {

        $stmt = $this->db->prepare("
            SELECT
                c.*,
                cat.category_name
            FROM courses c
            LEFT JOIN categories cat
                ON c.category_id = cat.category_id
            WHERE c.course_id = ?
        ");

        $stmt->execute([$id]);

        $course = $stmt->fetch();

        return $course ?: null;
    }

    public function createCourse(
        array $data
    ): int {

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

        return (int) $this->db->lastInsertId();
    }

    public function updateCourse(
        int $id,
        array $data
    ): bool {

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

        return $stmt->execute([
            $data["category_id"] ?? null,
            $data["course_name"],
            $data["course_code"],
            $data["description"] ?? null,
            $data["duration"] ?? null,
            $data["fee"] ?? null,
            $data["status"] ?? "Active",
            $id
        ]);
    }

    public function deleteCourse(
        int $id
    ): bool {

        $stmt = $this->db->prepare("
            DELETE FROM courses
            WHERE course_id = ?
        ");

        return $stmt->execute([$id]);
    }


    /* =========================
       LESSONS
       ========================= */

    public function getLessons(
        ?int $classId = null
    ): array {

        if ($classId !== null) {

            $stmt = $this->db->prepare("
                SELECT
                    l.*,
                    c.class_name,
                    co.course_name,
                    CONCAT(
                        t.first_name,
                        ' ',
                        t.last_name
                    ) AS teacher_name

                FROM lessons l

                INNER JOIN classes c
                    ON l.class_id = c.class_id

                INNER JOIN courses co
                    ON c.course_id = co.course_id

                INNER JOIN teachers t
                    ON l.teacher_id = t.teacher_id

                WHERE l.class_id = ?

                ORDER BY l.lesson_date
            ");

            $stmt->execute([$classId]);

        } else {

            $stmt = $this->db->query("
                SELECT
                    l.*,
                    c.class_name,
                    co.course_name,
                    CONCAT(
                        t.first_name,
                        ' ',
                        t.last_name
                    ) AS teacher_name

                FROM lessons l

                INNER JOIN classes c
                    ON l.class_id = c.class_id

                INNER JOIN courses co
                    ON c.course_id = co.course_id

                INNER JOIN teachers t
                    ON l.teacher_id = t.teacher_id

                ORDER BY l.lesson_date
            ");
        }

        return $stmt->fetchAll();
    }

    public function createLesson(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO lessons
            (
                class_id,
                teacher_id,
                lesson_title,
                description,
                lesson_date,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["class_id"],
            $data["teacher_id"],
            $data["lesson_title"],
            $data["description"] ?? null,
            $data["lesson_date"] ?? null,
            $data["status"] ?? "Scheduled"
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateLesson(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE lessons
            SET
                class_id = ?,
                teacher_id = ?,
                lesson_title = ?,
                description = ?,
                lesson_date = ?,
                status = ?
            WHERE lesson_id = ?
        ");

        return $stmt->execute([
            $data["class_id"],
            $data["teacher_id"],
            $data["lesson_title"],
            $data["description"] ?? null,
            $data["lesson_date"] ?? null,
            $data["status"] ?? "Scheduled",
            $id
        ]);
    }

    // Used by CourseController to gate materials() the same way
    // allMaterials()/lessons() are gated, now that students can fetch one
    // lesson's materials directly (the course-detail drill-down).
    public function getLessonClassId(
        int $lessonId
    ): ?int {

        $stmt = $this->db->prepare("
            SELECT class_id
            FROM lessons
            WHERE lesson_id = ?
        ");

        $stmt->execute([$lessonId]);

        $row = $stmt->fetch();

        return $row ? (int) $row["class_id"] : null;
    }

    public function deleteLesson(
        int $id
    ): bool {

        $stmt = $this->db->prepare("
            DELETE FROM lessons
            WHERE lesson_id = ?
        ");

        return $stmt->execute([$id]);
    }


    /* =========================
       LEARNING MATERIALS
       ========================= */

    public function getMaterials(
        int $lessonId
    ): array {

        $stmt = $this->db->prepare("
            SELECT
                lm.*,
                u.username AS uploaded_by_username

            FROM learning_materials lm

            INNER JOIN users u
                ON lm.uploaded_by = u.user_id

            WHERE lm.lesson_id = ?

            ORDER BY lm.uploaded_at DESC
        ");

        $stmt->execute([$lessonId]);

        return $stmt->fetchAll();
    }

    public function getAllMaterials(
        ?int $classId = null
    ): array {

        if ($classId !== null) {

            $stmt = $this->db->prepare("
                SELECT
                    lm.*,
                    u.username AS uploaded_by_username,
                    l.lesson_title,
                    l.class_id,
                    c.class_name,
                    co.course_name

                FROM learning_materials lm

                INNER JOIN users u
                    ON lm.uploaded_by = u.user_id

                INNER JOIN lessons l
                    ON lm.lesson_id = l.lesson_id

                INNER JOIN classes c
                    ON l.class_id = c.class_id

                INNER JOIN courses co
                    ON c.course_id = co.course_id

                WHERE l.class_id = ?

                ORDER BY lm.uploaded_at DESC
            ");

            $stmt->execute([$classId]);

        } else {

            $stmt = $this->db->query("
                SELECT
                    lm.*,
                    u.username AS uploaded_by_username,
                    l.lesson_title,
                    l.class_id,
                    c.class_name,
                    co.course_name

                FROM learning_materials lm

                INNER JOIN users u
                    ON lm.uploaded_by = u.user_id

                INNER JOIN lessons l
                    ON lm.lesson_id = l.lesson_id

                INNER JOIN classes c
                    ON l.class_id = c.class_id

                INNER JOIN courses co
                    ON c.course_id = co.course_id

                ORDER BY lm.uploaded_at DESC
            ");
        }

        return $stmt->fetchAll();
    }

    public function createMaterial(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO learning_materials
            (
                lesson_id,
                uploaded_by,
                title,
                material_type,
                file_path
            )
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["lesson_id"],
            $data["uploaded_by"],
            $data["title"],
            $data["material_type"],
            $data["file_path"] ?? null
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateMaterial(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE learning_materials
            SET
                title = ?,
                material_type = ?,
                file_path = ?,
                status = ?
            WHERE material_id = ?
        ");

        return $stmt->execute([
            $data["title"],
            $data["material_type"],
            $data["file_path"] ?? null,
            $data["status"] ?? "Active",
            $id
        ]);
    }

    public function deleteMaterial(
        int $id
    ): bool {

        $stmt = $this->db->prepare("
            DELETE FROM learning_materials
            WHERE material_id = ?
        ");

        return $stmt->execute([$id]);
    }


    /* =========================
       ACCESS CHECKS
       ========================= */

    // Used by CourseController to gate a class's lessons/materials to
    // students who are actually enrolled in it (before the payment check).
    public function isStudentEnrolledInClass(
        int $studentId,
        int $classId
    ): bool {

        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM enrollments
            WHERE student_id = ?
                AND class_id = ?
                AND status = 'Active'
        ");

        $stmt->execute([$studentId, $classId]);

        return (int) $stmt->fetchColumn() > 0;
    }
}