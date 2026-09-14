<?php

class CommunicationController
{
    private Communication $model;

    public function __construct(
        Communication $model
    ) {
        $this->model = $model;
    }


    public function announcements(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getAnnouncements()
        ]);
    }

    public function createAnnouncement(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $id =
            $this->model
                ->createAnnouncement(
                    $data,
                    (int) $_SESSION["user_id"]
                );

        echo json_encode([
            "success" => true,
            "message" =>
                "Announcement created successfully",
            "announcement_id" => $id
        ]);
    }

    public function updateAnnouncement(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->model
            ->updateAnnouncement($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Announcement updated successfully"
        ]);
    }

    public function deleteAnnouncement(
        int $id
    ): void {

        $this->model
            ->deleteAnnouncement($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Announcement deleted successfully"
        ]);
    }


    public function notifications(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getNotifications(
                        (int) $_SESSION["user_id"]
                    )
        ]);
    }

    public function createNotification(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->model
                ->createNotification($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Notification created successfully",
            "notification_id" => $id
        ]);
    }

    public function markNotificationRead(
        int $id
    ): void {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->model
            ->markNotificationRead(
                $id,
                (int) $_SESSION["user_id"]
            );

        echo json_encode([
            "success" => true,
            "message" =>
                "Notification marked as read"
        ]);
    }


    public function feedback(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->model->getFeedback()
        ]);
    }

    public function studentFeedback(
        int $studentId
    ): void {

        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getStudentFeedback(
                        $studentId
                    )
        ]);
    }

    public function createFeedback(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $rating = (int) $data["rating"];

        if ($rating < 1 || $rating > 5) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" =>
                    "Rating must be between 1 and 5"
            ]);

            return;
        }

        $id =
            $this->model
                ->createFeedback($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Feedback submitted successfully",
            "feedback_id" => $id
        ]);
    }

    public function updateFeedbackStatus(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->model
            ->updateFeedbackStatus(
                $id,
                $data["status"]
            );

        echo json_encode([
            "success" => true,
            "message" =>
                "Feedback status updated"
        ]);
    }


    public function activityLogs(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getActivityLogs()
        ]);
    }

    public function createActivityLog(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->model->logActivity(
                (int) $data["user_id"],
                $data["action"],
                $data["table_name"] ?? null,
                $data["record_id"] ?? null,
                $data["description"] ?? null
            );

        echo json_encode([
            "success" => true,
            "message" =>
                "Activity logged successfully",
            "log_id" => $id
        ]);
    }


    public function analytics(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->feedbackAnalytics()
        ]);
    }
}