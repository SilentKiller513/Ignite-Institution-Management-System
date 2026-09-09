<?php

    class RoleMiddleware
    {
        public static function allow(array $allowedRoles)
        {
            session_start();

            if(!isset($_SESSION["role_name"])) {
                http_response_code(401);

                echo json_encode([
                    "success" => false,
                    "message" => "Authentication required"
                ]);

                exit;
            }

            if(!in_array($_SESSION["role_name"], $allowedRoles)){
                http_response_code(403);

                echo json_encode([
                    "success" => false,
                    "message" => "Access denied"
                ]);

                exit;
            }
        }
    }