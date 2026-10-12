<?php

AuthMiddleware::check();

$action = $_GET["action"] ?? "";

switch ($action) {

    case "categories":
        $controller->categories();
        break;

    case "create-category":
        RoleMiddleware::allow(["Administrator"]);
        $controller->createCategory();
        break;

    case "update-category":
        RoleMiddleware::allow(["Administrator"]);
        $controller->updateCategory(
            (int) $_GET["id"]
        );
        break;

    case "delete-category":
        RoleMiddleware::allow(["Administrator"]);
        $controller->deleteCategory(
            (int) $_GET["id"]
        );
        break;


    case "courses":
        $controller->courses();
        break;

    case "get-course":
        $controller->getCourse(
            (int) $_GET["id"]
        );
        break;

    case "create-course":
        RoleMiddleware::allow(["Administrator"]);
        $controller->createCourse();
        break;

    case "update-course":
        RoleMiddleware::allow(["Administrator"]);
        $controller->updateCourse(
            (int) $_GET["id"]
        );
        break;

    case "delete-course":
        RoleMiddleware::allow(["Administrator"]);
        $controller->deleteCourse(
            (int) $_GET["id"]
        );
        break;


    case "lessons":
        $controller->lessons();
        break;

    case "create-lesson":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->createLesson();
        break;

    case "update-lesson":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->updateLesson(
            (int) $_GET["id"]
        );
        break;

    case "delete-lesson":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->deleteLesson(
            (int) $_GET["id"]
        );
        break;


    case "materials":
        $controller->materials();
        break;

    case "all-materials":
        $controller->allMaterials();
        break;

    case "create-material":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->createMaterial();
        break;

    case "update-material":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->updateMaterial(
            (int) $_GET["id"]
        );
        break;

    case "delete-material":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->deleteMaterial(
            (int) $_GET["id"]
        );
        break;


    case "upload-material":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->uploadMaterialFile();
        break;


    default:

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Course action not found"
        ]);
}