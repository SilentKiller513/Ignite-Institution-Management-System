<?php

class Assignment
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }


    /* =========================
       ASSIGNMENTS
       ========================= */

    public function getAll(): array
    {
        $stmt = $this->db->query("
            SELECT
                a.*,
                c.class_name,
                c.class_code,
                CONCAT(
                    t.first_name,
                    ' ',
                    t.last_name
                ) AS teacher_name

            FROM assignments a

            INNER JOIN classes c
                ON a.class_id = c.class_id

            INNER JOIN teachers t
                ON a.teacher_id = t.teacher_id

            ORDER BY a.due_date ASC
        ");

        return $stmt->fetchAll();
    }

    public function getById(
        int $id
    ): ?array {

        $stmt = $this->db->prepare("
            SELECT
                a.*,
                c.class_name,
                CONCAT(
                    t.first_name,
                    ' ',
                    t.last_name
                ) AS teacher_name

            FROM assignments a

            INNER JOIN classes c
                ON a.class_id = c.class_id

            INNER JOIN teachers t
                ON a.teacher_id = t.teacher_id

            WHERE a.assignment_id = ?
        ");

        $stmt->execute([$id]);

        $result = $stmt->fetch();

        return $result ?: null;
    }

    public function create(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO assignments
            (
                class_id,
                teacher_id,
                title,
                description,
                issue_date,
                due_date,
                max_marks,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["class_id"],
            $data["teacher_id"],
            $data["title"],
            $data["description"] ?? null,
            $data["issue_date"],
            $data["due_date"],
            $data["max_marks"],
            $data["status"] ?? "Draft"
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE assignments
            SET
                class_id = ?,
                teacher_id = ?,
                title = ?,
                description = ?,
                issue_date = ?,
                due_date = ?,
                max_marks = ?,
                status = ?
            WHERE assignment_id = ?
        ");

        return $stmt->execute([
            $data["class_id"],
            $data["teacher_id"],
            $data["title"],
            $data["description"] ?? null,
            $data["issue_date"],
            $data["due_date"],
            $data["max_marks"],
            $data["status"] ?? "Draft",
            $id
        ]);
    }

    public function delete(
        int $id
    ): bool {

        $stmt = $this->db->prepare("
            DELETE FROM assignments
            WHERE assignment_id = ?
        ");

        return $stmt->execute([$id]);
    }


    /* =========================
       ASSIGNMENT MATERIALS
       (materials a teacher attaches when creating/editing an assignment —
       reuses the same learning_materials rows used for lessons)
       ========================= */

    public function getAssignmentMaterials(
        int $assignmentId
    ): array {

        $stmt = $this->db->prepare("
            SELECT
                lm.*
            FROM assignment_materials am
            INNER JOIN learning_materials lm
                ON am.material_id = lm.material_id
            WHERE am.assignment_id = ?
            ORDER BY lm.uploaded_at DESC
        ");

        $stmt->execute([$assignmentId]);

        return $stmt->fetchAll();
    }

    /**
     * Replaces the full set of materials attached to an assignment with
     * the given list of material_ids (an empty array detaches everything).
     */
    public function setAssignmentMaterials(
        int $assignmentId,
        array $materialIds
    ): bool {

        $this->db->beginTransaction();

        try {

            $del = $this->db->prepare("
                DELETE FROM assignment_materials
                WHERE assignment_id = ?
            ");
            $del->execute([$assignmentId]);

            if (!empty($materialIds)) {

                $ins = $this->db->prepare("
                    INSERT INTO assignment_materials
                    (assignment_id, material_id)
                    VALUES (?, ?)
                ");

                foreach ($materialIds as $materialId) {
                    $ins->execute([
                        $assignmentId,
                        (int) $materialId
                    ]);
                }
            }

            $this->db->commit();

            return true;

        } catch (PDOException $e) {

            $this->db->rollBack();

            throw $e;
        }
    }


    /* =========================
       SUBMISSIONS
       ========================= */

    public function getSubmissions(
        int $assignmentId
    ): array {

        $stmt = $this->db->prepare("
            SELECT
                s.*,
                st.student_number,
                st.first_name,
                st.last_name,
                a.title AS assignment_title

            FROM submissions s

            INNER JOIN students st
                ON s.student_id = st.student_id

            INNER JOIN assignments a
                ON s.assignment_id = a.assignment_id

            WHERE s.assignment_id = ?

            ORDER BY s.submitted_at DESC
        ");

        $stmt->execute([$assignmentId]);

        return $stmt->fetchAll();
    }

    public function getStudentSubmissions(
        int $studentId
    ): array {

        $stmt = $this->db->prepare("
            SELECT
                s.*,
                a.title,
                a.due_date,
                a.max_marks

            FROM submissions s

            INNER JOIN assignments a
                ON s.assignment_id = a.assignment_id

            WHERE s.student_id = ?

            ORDER BY s.submitted_at DESC
        ");

        $stmt->execute([$studentId]);

        return $stmt->fetchAll();
    }

    public function createSubmission(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO submissions
            (
                assignment_id,
                student_id,
                file_path,
                status
            )
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["assignment_id"],
            $data["student_id"],
            $data["file_path"] ?? null,
            $data["status"] ?? "Submitted"
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function gradeSubmission(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE submissions
            SET
                marks = ?,
                status = ?
            WHERE submission_id = ?
        ");

        return $stmt->execute([
            $data["marks"],
            $data["status"] ?? "Graded",
            $id
        ]);
    }


    /* =========================
       PROGRESS
       ========================= */

    public function getProgress(
        int $studentId
    ): array {

        $stmt = $this->db->prepare("
            SELECT
                p.*,
                c.class_name,
                c.class_code

            FROM progress p

            INNER JOIN classes c
                ON p.class_id = c.class_id

            WHERE p.student_id = ?

            ORDER BY p.updated_at DESC
        ");

        $stmt->execute([$studentId]);

        return $stmt->fetchAll();
    }

    public function createOrUpdateProgress(
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            INSERT INTO progress
            (
                student_id,
                class_id,
                completion_percentage,
                average_marks
            )
            VALUES (?, ?, ?, ?)

            ON DUPLICATE KEY UPDATE
                completion_percentage =
                    VALUES(completion_percentage),
                average_marks =
                    VALUES(average_marks)
        ");

        return $stmt->execute([
            $data["student_id"],
            $data["class_id"],
            $data["completion_percentage"] ?? 0,
            $data["average_marks"] ?? 0
        ]);
    }


    /* =========================
       ASSIGNMENT FEEDBACK
       ========================= */

    public function getFeedback(
        int $submissionId
    ): array {

        $stmt = $this->db->prepare("
            SELECT
                af.*,
                CONCAT(
                    t.first_name,
                    ' ',
                    t.last_name
                ) AS teacher_name

            FROM assignment_feedback af

            INNER JOIN teachers t
                ON af.teacher_id = t.teacher_id

            WHERE af.submission_id = ?

            ORDER BY af.created_at DESC
        ");

        $stmt->execute([$submissionId]);

        return $stmt->fetchAll();
    }

    public function createFeedback(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO assignment_feedback
            (
                submission_id,
                teacher_id,
                feedback_text
            )
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $data["submission_id"],
            $data["teacher_id"],
            $data["feedback_text"]
        ]);

        return (int) $this->db->lastInsertId();
    }
}
