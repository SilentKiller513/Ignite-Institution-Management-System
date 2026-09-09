<?php
    header("Content-Type: application/json");

    $requestUri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

    if(strpos($requestUri, "/payments") !== false){

        require_once __DIR__ . "/routes/payments.php";

    } else {

        http_response_code(404);

        echo  json_encode([
            "success" => false,
            "message" => "API endpoint not found"
        ]);
    }