<?php

AuthMiddleware::check();

$action = $_GET["action"] ?? "";

switch ($action) {

    case "packages":
        $controller->packages();
        break;

    case "create-package":
        RoleMiddleware::allow(["Admininstrator"]);
        $controller->createPackage();
        break;

    case "update-package":
        RoleMiddleware::allow(["Administrator"]);
        $controller->updatePackage(
            (int) $_GET["id"]
        );
        break;

    case "delete-package":
        RoleMiddleware::allow(["Administrator"]);
        $controller->deletePackage(
            (int) $_GET["id"]
        );
        break;


    case "payments":
        RoleMiddleware::allow([
            "Administrator",
            "Student"
        ]);
        $controller->payments();
        break;

    case "student-payments":
        $controller->studentPayments(
            (int) $_GET["student_id"]
        );
        break;

    case "create-payment":
        RoleMiddleware::allow([
            "Administrator",
            "Student"
        ]);
        $controller->createPayment();
        break;

    case "update-payment":
        RoleMiddleware::allow(["Administrator"]);
        $controller->updatePayment(
            (int) $_GET["id"]
        );
        break;


    case "invoices":
        $controller->invoices();
        break;

    case "create-invoice":
        RoleMiddleware::allow(["Administrator"]);
        $controller->createInvoice();
        break;


    case "complaints":
        $controller->complaints();
        break;

    case "student-complaints":
        $controller->studentComplaints(
            (int) $_GET["student_id"]
        );
        break;

    case "create-complaint":
        RoleMiddleware::allow(["Student"]);
        $controller->createComplaint();
        break;

    case "respond-complaint":
        RoleMiddleware::allow([
            "Administrator",
            "Teacher"
        ]);
        $controller->respondComplaint(
            (int) $_GET["id"]
        );
        break;


    default:

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" =>
                "Payment action not found"
        ]);
}