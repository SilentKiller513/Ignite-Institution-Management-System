<?php

AuthMiddleware::check();

$action = $_GET["action"] ?? "";

switch ($action) {

    /* =====================
       ANNOUNCEMENTS
       ===================== */

    case "announcements":
        $controller->announcements();
        break;

    case "create-announcement":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->createAnnouncement();
        break;

    case "update-announcement":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->updateAnnouncement(
            (int) $_GET["id"]
        );
        break;

    case "delete-announcement":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->deleteAnnouncement(
            (int) $_GET["id"]
        );
        break;


    /* =====================
       NOTIFICATIONS
       ===================== */

    case "notifications":
        $controller->notifications();
        break;

    case "create-notification":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->createNotification();
        break;

    case "read-notification":
        $controller->markNotificationRead(
            (int) $_GET["id"]
        );
        break;


    /* =====================
       FEEDBACK
       ===================== */

    case "feedback":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->feedback();
        break;

    case "student-feedback":
        $controller->studentFeedback(
            (int) $_GET["student_id"]
        );
        break;

    case "create-feedback":
        RoleMiddleware::allow(["Student"]);
        $controller->createFeedback();
        break;

    case "update-feedback-status":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->updateFeedbackStatus(
            (int) $_GET["id"]
        );
        break;


    /* =====================
       ACTIVITY LOGS
       ===================== */

    case "activity-logs":
        RoleMiddleware::allow(["Administrator"]);
        $controller->activityLogs();
        break;

    case "create-activity-log":
        $controller->createActivityLog();
        break;


    /* =====================
       ANALYTICS
       ===================== */

    case "analytics":
        RoleMiddleware::allow(["Administrator"]);
        $controller->analytics();
        break;


    default:

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" =>
                "Communication action not found"
        ]);
}