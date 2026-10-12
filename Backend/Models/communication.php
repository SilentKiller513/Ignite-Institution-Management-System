<?php

class Communication
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }


    /* =========================
       ANNOUNCEMENTS
       ========================= */

    public function getAnnouncements(): array
    {
        $stmt = $this->db->query("
            SELECT
                a.*,
                u.username AS creator,
                r.role_name AS target_role_name

            FROM announcements a

            INNER JOIN users u
                ON a.created_by = u.user_id

            LEFT JOIN roles r
                ON a.target_role = r.role_id

            ORDER BY a.publish_date DESC
        ");

        return $stmt->fetchAll();
    }

    public function createAnnouncement(
        array $data,
        int $userId
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO announcements
            (
                created_by,
                title,
                content,
                target_role,
                publish_date,
                expiry_date,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $userId,
            $data["title"],
            $data["content"],
            $data["target_role"] ?? null,
            $data["publish_date"] ?? date("Y-m-d H:i:s"),
            $data["expiry_date"] ?? null,
            $data["status"] ?? "Draft"
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateAnnouncement(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE announcements
            SET
                title = ?,
                content = ?,
                target_role = ?,
                publish_date = ?,
                expiry_date = ?,
                status = ?
            WHERE announcement_id = ?
        ");

        return $stmt->execute([
            $data["title"],
            $data["content"],
            $data["target_role"] ?? null,
            $data["publish_date"],
            $data["expiry_date"] ?? null,
            $data["status"] ?? "Draft",
            $id
        ]);
    }

    public function deleteAnnouncement(
        int $id
    ): bool {

        $stmt = $this->db->prepare("
            DELETE FROM announcements
            WHERE announcement_id = ?
        ");

        return $stmt->execute([$id]);
    }


    /* =========================
       NOTIFICATIONS
       ========================= */

    public function getNotifications(
        int $userId
    ): array {

        $stmt = $this->db->prepare("
            SELECT *
            FROM notifications
            WHERE user_id = ?
            ORDER BY created_at DESC
        ");

        $stmt->execute([$userId]);

        return $stmt->fetchAll();
    }

    public function createNotification(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO notifications
            (
                user_id,
                title,
                message,
                notification_type
            )
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["user_id"],
            $data["title"],
            $data["message"],
            $data["notification_type"] ?? null
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function markNotificationRead(
        int $id,
        int $userId
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE notifications
            SET is_read = TRUE
            WHERE notification_id = ?
            AND user_id = ?
        ");

        return $stmt->execute([
            $id,
            $userId
        ]);
    }


    /* =========================
       FEEDBACK
       ========================= */

    public function getFeedback(): array
    {
        $stmt = $this->db->query("
            SELECT
                f.*,
                s.student_number,
                CONCAT(
                    s.first_name,
                    ' ',
                    s.last_name
                ) AS student_name,
                c.class_name

            FROM feedback f

            INNER JOIN students s
                ON f.student_id = s.student_id

            INNER JOIN classes c
                ON f.class_id = c.class_id

            ORDER BY f.submitted_at DESC
        ");

        return $stmt->fetchAll();
    }

    public function getStudentFeedback(
        int $studentId
    ): array {

        $stmt = $this->db->prepare("
            SELECT
                f.*,
                c.class_name

            FROM feedback f

            INNER JOIN classes c
                ON f.class_id = c.class_id

            WHERE f.student_id = ?

            ORDER BY f.submitted_at DESC
        ");

        $stmt->execute([$studentId]);

        return $stmt->fetchAll();
    }

    public function createFeedback(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO feedback
            (
                student_id,
                class_id,
                rating,
                feedback_text
            )
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["student_id"],
            $data["class_id"],
            $data["rating"],
            $data["feedback_text"] ?? null
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateFeedbackStatus(
        int $id,
        string $status
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE feedback
            SET status = ?
            WHERE feedback_id = ?
        ");

        return $stmt->execute([
            $status,
            $id
        ]);
    }


    /* =========================
       ACTIVITY LOGS
       ========================= */

    public function logActivity(
        int $userId,
        string $action,
        ?string $tableName,
        ?int $recordId,
        ?string $description
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO activity_logs
            (
                user_id,
                action,
                table_name,
                record_id,
                description,
                ip_address
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $userId,
            $action,
            $tableName,
            $recordId,
            $description,
            $_SERVER["REMOTE_ADDR"] ?? null
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function getActivityLogs(): array
    {
        $stmt = $this->db->query("
            SELECT
                al.*,
                u.username

            FROM activity_logs al

            INNER JOIN users u
                ON al.user_id = u.user_id

            ORDER BY al.created_at DESC
        ");

        return $stmt->fetchAll();
    }


    /* =========================
       FEEDBACK ANALYTICS
       ========================= */

    public function feedbackAnalytics(): array
    {
        $stmt = $this->db->query("
            SELECT
                COUNT(*) AS total_feedback,
                ROUND(AVG(rating), 2) AS average_rating,

                SUM(
                    CASE
                        WHEN status = 'Pending'
                        THEN 1
                        ELSE 0
                    END
                ) AS pending_feedback,

                SUM(
                    CASE
                        WHEN status = 'Reviewed'
                        THEN 1
                        ELSE 0
                    END
                ) AS reviewed_feedback

            FROM feedback
        ");

        return $stmt->fetch();
    }
}