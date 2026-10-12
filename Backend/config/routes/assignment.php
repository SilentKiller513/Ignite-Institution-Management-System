<?php

AuthMiddleware::check();

$action = $_GET["action"] ?? "";

switch ($action) {

    case "list":
        $controller->getAll();
        break;

    case "get":
        $controller->getById(
            (int) $_GET["id"]
        );
        break;

    case "create":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->create();
        break;

    case "update":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->update(
            (int) $_GET["id"]
        );
        break;

    case "delete":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->delete(
            (int) $_GET["id"]
        );
        break;


    case "materials":
        $controller->materials(
            (int) $_GET["assignment_id"]
        );
        break;


    case "submissions":
        $controller->submissions(
            (int) $_GET["assignment_id"]
        );
        break;

    case "student-submissions":
        $controller->studentSubmissions(
            (int) $_GET["student_id"]
        );
        break;

    case "submit":
        RoleMiddleware::allow(["Student"]);
        $controller->submit();
        break;

    case "grade":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->grade(
            (int) $_GET["id"]
        );
        break;


    case "progress":
        $controller->progress(
            (int) $_GET["student_id"]
        );
        break;

    case "save-progress":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->saveProgress();
        break;


    case "feedback":
        $controller->feedback(
            (int) $_GET["submission_id"]
        );
        break;

    case "create-feedback":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->createFeedback();
        break;


    default:

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" =>
                "Assignment action not found"
        ]);
}
