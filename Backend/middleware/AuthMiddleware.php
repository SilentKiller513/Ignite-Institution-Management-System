<?php

class AuthMiddleware
{
    public static function check(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION["user_id"])) {

            http_response_code(401);

            echo json_encode([
                "success" => false,
                "message" => "Authentication required"
            ]);

            exit;
        }

        return $_SESSION;
    }
}