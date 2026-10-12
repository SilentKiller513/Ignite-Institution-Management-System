<?php

AuthMiddleware::check();

// Every number on this dashboard spans the whole institution, so it's
// Administrator-only, same as payment?action=payments.
RoleMiddleware::allow(["Administrator"]);

$action = $_GET["action"] ?? "";

switch ($action) {

    case "overview":
        $controller->overview();
        break;

    case "dashboard":
        $controller->dashboard();
        break;

    default:

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Reports action not found"
        ]);
}
