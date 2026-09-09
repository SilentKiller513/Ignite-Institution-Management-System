<?php


AuthMiddleware::check();



$action=$_GET["action"] ?? "";



switch($action)
{


case "courses":

    $controller->courses();

break;





case "course":

    $controller->course(
        $_GET["id"]
    );

break;






case "create-course":

    RoleMiddleware::allow([
        "Admin"
    ]);

    $controller->createCourse();

break;






case "update-course":

    RoleMiddleware::allow([
        "Admin"
    ]);

    $controller->updateCourse(
        $_GET["id"]
    );

break;






case "delete-course":

    RoleMiddleware::allow([
        "Admin"
    ]);

    $controller->deleteCourse(
        $_GET["id"]
    );

break;







case "course-subjects":

    $controller->courseSubjects(
        $_GET["id"]
    );

break;







case "assign-subject":

    RoleMiddleware::allow([
        "Admin"
    ]);

    $controller->assignSubject();

break;







case "remove-subject":

    RoleMiddleware::allow([
        "Admin"
    ]);

    $controller->removeSubject(
        $_GET["id"]
    );

break;







case "search":

    $controller->search();

break;







case "statistics":

    RoleMiddleware::allow([
        "Admin"
    ]);

    $controller->statistics();

break;







default:


http_response_code(404);


echo json_encode([

    "success"=>false,

    "message"=>"Invalid course action"

]);


}