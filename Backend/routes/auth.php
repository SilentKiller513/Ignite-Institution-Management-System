<?php

switch ($_GET["action"] ?? "") {

    case "login":

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo json_encode([
                "success" => false,
                "message" => "Method not allowed"
            ]);
            break;
        }

        $controller->login();
        break;


    case "register":

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo json_encode([
                "success" => false,
                "message" => "Method not allowed"
            ]);
            break;
        }

        $controller->register();
        break;


    case "logout":

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo json_encode([
                "success" => false,
                "message" => "Method not allowed"
            ]);
            break;
        }

        $controller->logout();
        break;


    case "me":

        if ($_SERVER["REQUEST_METHOD"] !== "GET") {
            http_response_code(405);
            echo json_encode([
                "success" => false,
                "message" => "Method not allowed"
            ]);
            break;
        }

        $controller->me();
        break;


    default:

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Authentication action not found"
        ]);
}