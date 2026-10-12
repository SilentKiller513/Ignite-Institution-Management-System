<?php

AuthMiddleware::check();

$action = $_GET["action"] ?? "";

switch ($action) {

    case "list":

        RoleMiddleware::allow([
            "Administrator",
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
            "Administrator"
        ]);

        $controller->create();
        break;


    case "update":

        RoleMiddleware::allow([
            "Administrator"
        ]);

        $controller->update(
            (int) ($_GET["id"] ?? 0)
        );

        break;


    case "delete":

        RoleMiddleware::allow([
            "Administrator"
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

        // A Student may self-enroll into a class (see
        // StudentController::createEnrollment, which forces student_id to
        // the caller's own record regardless of what's submitted).
        // Administrator can still enroll a student on their behalf.
        RoleMiddleware::allow([
            "Administrator",
            "Student"
        ]);

        $controller->createEnrollment();
        break;


    case "update-enrollment":

        RoleMiddleware::allow([
            "Administrator"
        ]);

        $controller->updateEnrollment(
            (int) ($_GET["id"] ?? 0)
        );

        break;


    case "delete-enrollment":

        RoleMiddleware::allow([
            "Administrator"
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
            "Administrator",
            "Teacher"
        ]);

        $controller->createAttendance();
        break;


    case "update-attendance":

        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);

        $controller->updateAttendance(
            (int) ($_GET["id"] ?? 0)
        );

        break;


    case "delete-attendance":

        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);

        $controller->deleteAttendance(
            (int) ($_GET["id"] ?? 0)
        );

        break;


    case "class-roster":

        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);

        $controller->classRoster();
        break;


    case "all-attendance":

        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);

        $controller->allAttendance();
        break;


    default:

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Student action not found"
        ]);
}