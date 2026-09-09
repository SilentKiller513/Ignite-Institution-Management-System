<?php


AuthMiddleware::check();



$action=$_GET["action"] ?? "";



switch($action)
{


case "teachers":

    $controller->teachers();

break;



case "get-teacher":

    $controller->getTeacher(
        $_GET["id"]
    );

break;




case "create-teacher":

    RoleMiddleware::allow([
        "Admin"
    ]);

    $controller->createTeacher();

break;




case "update-teacher":

    RoleMiddleware::allow([
        "Admin"
    ]);

    $controller->updateTeacher(
        $_GET["id"]
    );

break;



case "delete-teacher":

    RoleMiddleware::allow([
        "Admin"
    ]);

    $controller->deleteTeacher(
        $_GET["id"]
    );

break;





case "subjects":

    $controller->subjects();

break;



case "create-subject":

    RoleMiddleware::allow([
        "Admin"
    ]);

    $controller->createSubject();

break;





case "classrooms":

    $controller->classrooms();

break;




case "create-classroom":

    RoleMiddleware::allow([
        "Admin"
    ]);

    $controller->createClassroom();

break;





case "classes":

    $controller->classes();

break;




case "create-class":

    RoleMiddleware::allow([
        "Admin"
    ]);

    $controller->createClass();

break;






case "timetable":

    $controller->timetable();

break;




case "create-timetable":

    RoleMiddleware::allow([
        "Admin",
        "Teacher"
    ]);

    $controller->createTimetable();

break;





default:


    http_response_code(404);


    echo json_encode([

        "success"=>false,

        "message"=>"Invalid teacher action"

    ]);



}