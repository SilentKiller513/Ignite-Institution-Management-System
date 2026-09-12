<?php

class AuthController
{
    private User $userModel;

    public function __construct(User $userModel)
    {
        $this->userModel = $userModel;
    }

    public function login(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $email = trim($data["email"] ?? "");
        $password = $data["password"] ?? "";

        if ($email === "" || $password === "") {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => "Email and password are required"
            ]);

            return;
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user) {

            http_response_code(401);

            echo json_encode([
                "success" => false,
                "message" => "Invalid email or password"
            ]);

            return;
        }

        if ($user["status"] !== "Active") {

            http_response_code(403);

            echo json_encode([
                "success" => false,
                "message" => "Account is inactive"
            ]);

            return;
        }

        if (
            !password_verify(
                $password,
                $user["password_hash"]
            )
        ) {

            http_response_code(401);

            echo json_encode([
                "success" => false,
                "message" => "Invalid email or password"
            ]);

            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["role_id"] = $user["role_id"];
        $_SESSION["role_name"] = $user["role_name"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["email"] = $user["email"];

        $this->userModel->updateLastLogin(
            (int) $user["user_id"]
        );

        echo json_encode([
            "success" => true,
            "message" => "Login successful",
            "user" => [
                "user_id" => $user["user_id"],
                "username" => $user["username"],
                "email" => $user["email"],
                "role_id" => $user["role_id"],
                "role_name" => $user["role_name"]
            ]
        ]);
    }

    public function register(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $username = trim($data["username"] ?? "");
        $email = trim($data["email"] ?? "");
        $password = $data["password"] ?? "";

        if (
            $username === "" ||
            $email === "" ||
            $password === ""
        ) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => "All fields are required"
            ]);

            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => "Invalid email address"
            ]);

            return;
        }

        if (strlen($password) < 8) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" =>
                    "Password must be at least 8 characters"
            ]);

            return;
        }

        if (
            $this->userModel->usernameOrEmailExists(
                $username,
                $email
            )
        ) {

            http_response_code(409);

            echo json_encode([
                "success" => false,
                "message" =>
                    "Username or email already exists"
            ]);

            return;
        }

        /*
         * Public registration creates a Student account.
         * Do NOT allow users to submit role_id from the
         * registration form and create themselves as Admin.
         */

        $studentRoleId =
            $this->userModel->getRoleIdByName("Student");

        if (!$studentRoleId) {

            http_response_code(500);

            echo json_encode([
                "success" => false,
                "message" =>
                    "Student role has not been configured"
            ]);

            return;
        }

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $userId = $this->userModel->create(
            $studentRoleId,
            $username,
            $email,
            $passwordHash
        );

        echo json_encode([
            "success" => true,
            "message" => "Registration successful",
            "user_id" => $userId
        ]);
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                "",
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();

        echo json_encode([
            "success" => true,
            "message" => "Logout successful"
        ]);
    }

    public function me(): void
    {
        $session = AuthMiddleware::check();

        echo json_encode([
            "success" => true,
            "user" => [
                "user_id" => $session["user_id"],
                "username" => $session["username"],
                "email" => $session["email"],
                "role_id" => $session["role_id"],
                "role_name" => $session["role_name"]
            ]
        ]);
    }
}