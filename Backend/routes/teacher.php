<?php

AuthMiddleware::check();

$action = $_GET["action"] ?? "";

switch ($action) {

    case "list":
        $controller->getTeachers();
        break;

    case "get":
        $controller->getTeacher(
            (int) $_GET["id"]
        );
        break;

    case "create":
        RoleMiddleware::allow(["Administrator"]);
        $controller->createTeacher();
        break;

    case "update":
        RoleMiddleware::allow(["Administrator"]);
        $controller->updateTeacher(
            (int) $_GET["id"]
        );
        break;

    case "delete":
        RoleMiddleware::allow(["Administrator"]);
        $controller->deleteTeacher(
            (int) $_GET["id"]
        );
        break;


    case "subjects":
        $controller->subjects();
        break;

    case "create-subject":
        RoleMiddleware::allow(["Administrator"]);
        $controller->createSubject();
        break;

    case "update-subject":
        RoleMiddleware::allow(["Administrator"]);
        $controller->updateSubject(
            (int) $_GET["id"]
        );
        break;

    case "delete-subject":
        RoleMiddleware::allow(["Administrator"]);
        $controller->deleteSubject(
            (int) $_GET["id"]
        );
        break;


    case "classrooms":
        $controller->classrooms();
        break;

    case "create-classroom":
        RoleMiddleware::allow(["Administrator"]);
        $controller->createClassroom();
        break;

    case "update-classroom":
        RoleMiddleware::allow(["Administrator"]);
        $controller->updateClassroom(
            (int) $_GET["id"]
        );
        break;

    case "delete-classroom":
        RoleMiddleware::allow(["Administrator"]);
        $controller->deleteClassroom(
            (int) $_GET["id"]
        );
        break;


    case "classes":
        $controller->classes();
        break;

    case "create-class":
        RoleMiddleware::allow(["Administrator"]);
        $controller->createClass();
        break;

    case "update-class":
        RoleMiddleware::allow(["Administrator"]);
        $controller->updateClass(
            (int) $_GET["id"]
        );
        break;

    case "delete-class":
        RoleMiddleware::allow(["Administrator"]);
        $controller->deleteClass(
            (int) $_GET["id"]
        );
        break;


    case "timetable":
        $controller->timetable();
        break;

    case "create-timetable":
        RoleMiddleware::allow(["Administrator"]);
        $controller->createTimetable();
        break;

    case "update-timetable":
        RoleMiddleware::allow(["Administrator"]);
        $controller->updateTimetable(
            (int) $_GET["id"]
        );
        break;

    case "delete-timetable":
        RoleMiddleware::allow(["Administrator"]);
        $controller->deleteTimetable(
            (int) $_GET["id"]
        );
        break;


    default:

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Teacher action not found"
        ]);
}