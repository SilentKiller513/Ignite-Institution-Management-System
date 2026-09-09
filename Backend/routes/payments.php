<?php
    require_once __DIR__ . "/../config/database.php";
    require_once __DIR__ . "/../controller/PaymentController.php";

    header("Content-Type: application/json");

    $controller = new PaymentController($pdo);

    $method = $_SERVER["REQUEST_METHOD"];

    $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

    $uri = trim($uri, "/");

    $parts = explode("/", $uri);

    if ($method === "GET" && count($parts) === 3){
        $controller->getAll();
    }
    elseif ($method === "GET" && count($parts) === 4){
        $id = $parts[3];

        $controller->getById($id);
    }
    elseif ($method === "GET" && count($parts) === 5 && $parts[3] === "student"){
        $studentId = $parts[4];

        $controller->getByStudent($studentId);
    }
    elseif ($method === "POST" && count($parts) === 3){
        $controller->create();
    }
    elseif ($method ===  "PUT" && count($parts) === 4){
        $id = $parts[3];
        
        $controller->update($id);
    }
    elseif ($method === "DELETE" && count($parts) === 4){
        $id = $parts[3];

        $controller->delete($id);
    }
    else{
        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Endpoint not found"
        ]);
    }