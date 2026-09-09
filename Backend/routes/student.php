<?php

AuthMiddleware::check();

$action = $_GET["action"] ?? "";

switch ($action) {

    case "list":

        RoleMiddleware::allow([
            "Admin",
            "Teacher"
        ]);

        $controller->getAll();
        break;


    case "get":

        $controller->getById(
            (int) ($_GET["id"] ?? 0)
        );

        break;


    case "create":

        RoleMiddleware::allow([
            "Admin"
        ]);

        $controller->create();
        break;


    case "update":

        RoleMiddleware::allow([
            "Admin"
        ]);

        $controller->update(
            (int) ($_GET["id"] ?? 0)
        );

        break;


    case "delete":

        RoleMiddleware::allow([
            "Admin"
        ]);

        $controller->delete(
            (int) ($_GET["id"] ?? 0)
        );

        break;


    case "enrollments":

        $controller->getEnrollments(
            (int) ($_GET["student_id"] ?? 0)
        );

        break;


    case "create-enrollment":

        RoleMiddleware::allow([
            "Admin"
        ]);

        $controller->createEnrollment();
        break;


    case "update-enrollment":

        RoleMiddleware::allow([
            "Admin"
        ]);

        $controller->updateEnrollment(
            (int) ($_GET["id"] ?? 0)
        );

        break;


    case "delete-enrollment":

        RoleMiddleware::allow([
            "Admin"
        ]);

        $controller->deleteEnrollment(
            (int) ($_GET["id"] ?? 0)
        );

        break;


    case "attendance":

        $controller->getAttendance(
            (int) ($_GET["student_id"] ?? 0)
        );

        break;


    case "create-attendance":

        RoleMiddleware::allow([
            "Admin",
            "Teacher"
        ]);

        $controller->createAttendance();
        break;


    case "update-attendance":

        RoleMiddleware::allow([
            "Admin",
            "Teacher"
        ]);

        $controller->updateAttendance(
            (int) ($_GET["id"] ?? 0)
        );

        break;


    case "delete-attendance":

        RoleMiddleware::allow([
            "Admin",
            "Teacher"
        ]);

        $controller->deleteAttendance(
            (int) ($_GET["id"] ?? 0)
        );

        break;


    default:

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Student action not found"
        ]);
}