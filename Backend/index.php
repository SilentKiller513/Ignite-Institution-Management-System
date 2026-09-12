<?php

header("Content-Type: application/json");

require_once __DIR__ . "/config/database.php";

require_once __DIR__ . "/middleware/AuthMiddleware.php";
require_once __DIR__ . "/middleware/RoleMiddleware.php";

require_once __DIR__ . "/Models/user.php";
require_once __DIR__ . "/Models/Student.php";
require_once __DIR__ . "/Models/teacher.php";
require_once __DIR__ . "/Models/Course.php";
require_once __DIR__ . "/Models/assignment.php";
require_once __DIR__ . "/Models/payment.php";
require_once __DIR__ . "/Models/communication.php";

require_once __DIR__ . "/controller/AuthController.php";
require_once __DIR__ . "/controller/StudentController.php";
require_once __DIR__ . "/controller/teacherController.php";
require_once __DIR__ . "/controller/CourseController.php";
require_once __DIR__ . "/controller/assignmentController.php";
require_once __DIR__ . "/controller/PaymentController.php";
require_once __DIR__ . "/controller/communicationController.php";


$database = new Database();

$db = $database->connect();


/* =========================
   CREATE Models
   ========================= */

$userModel =
    new User($db);

$studentModel =
    new Student($db);

$teacherModel =
    new Teacher($db);

$courseModel =
    new Course($db);

$assignmentModel =
    new Assignment($db);

$paymentModel =
    new Payment($db);

$communicationModel =
    new Communication($db);


/* =========================
   CREATE CONTROLLERS
   ========================= */

$authController =
    new AuthController($userModel);

$studentController =
    new StudentController($studentModel);

$teacherController =
    new TeacherController($teacherModel);

$courseController =
    new CourseController($courseModel);

$assignmentController =
    new AssignmentController(
        $assignmentModel
    );

$paymentController =
    new PaymentController(
        $paymentModel
    );

$communicationController =
    new CommunicationController(
        $communicationModel
    );


/* =========================
   ROUTING
   ========================= */

$path = parse_url(
    $_SERVER["REQUEST_URI"],
    PHP_URL_PATH
);

$path = trim($path, "/");

$parts = explode("/", $path);


/*
 * Expected:
 *
 * /api/auth
 * /api/student
 * /api/teacher
 * /api/course
 * /api/assignment
 * /api/payment
 * /api/communication
 */

$module = $parts[1] ?? "";


switch ($module) {

    case "auth":

        $controller = $authController;

        require __DIR__ . "/routes/auth.php";

        break;


    case "student":

        $controller = $studentController;

        require __DIR__ . "/routes/student.php";

        break;


    case "teacher":

        $controller = $teacherController;

        require __DIR__ . "/routes/teacher.php";

        break;


    case "course":

        $controller = $courseController;

        require __DIR__ . "/routes/course.php";

        break;


    case "assignment":

        $controller = $assignmentController;

        require __DIR__ . "/routes/assignment.php";

        break;


    case "payment":

        $controller = $paymentController;

        require __DIR__ . "/routes/payments.php";

        break;


    case "communication":

        $controller = $communicationController;

        require __DIR__ . "/routes/communication.php";

        break;


    default:

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "API endpoint not found"
        ]);
}