<?php
    
    class AuthController
    {
        private PDO $db;

        public function __construct(PDO $db)
        {
            $this->db = $db;
        }

        public function login()
        {
            $data = json_decode(file_get_contents("php://input"),true);

            $email = trim($data["email"] ?? "");
            $password = $data["password"] ?? "";

            if($email === "" || $password === ""){
                http_response_code(400);

                echo json_encode([
                    "success" => false,
                    "message" => "Email and password are required"
                ]);

                return;
            }

            $sql = "SELECT
                        u.user_id,
                        u.username,
                        u.email,
                        u.password_hash,
                        u.status,
                        r.role_id,
                        r.role_name
                    FROM users u
                    INNER JOIN roles r
                        ON u.role_id = r.role_id
                    WHERE u.email = ?
                    LIMIT 1
                    ";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$email]);

            $user = $stmt->fetch();

            if(!$user) {
                http_response_code(401);

                echo json_encode([
                    "success" => false,
                    "message" => "Invalid email or password"
                ]);

                return;
            }

            if($user["status"] !== "Active") {
                http_response_code(401);

                echo json_encode([
                    "success" => false,
                    "message" => "This account is inactive"
                ]);

                return;
            }

            if(!password_verify($password,$user["password_hash"])) {
                http_response_code(401);

                echo json_encode([
                    "success" => false,
                    "message" => "Invalid email or password"
                ]);

                return;
            }

            session_start();

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["role_id"] = $user["role_id"];
            $_SESSION["role_name"] = $user["role_name"];
            $_SESSION["username"] = $user["username"];

            $update = $this->db->prepare("
                UPDATE users
                SET last_login = NOW()
                WHERE user_id = ?
            ");

            $update->execute([$user["user_id"]]);

            echo json_encode([
                "success" => true,
                "message" => "Login Successful",
                "user" => [
                    "user_id" => $user["user_id"],
                    "username" => $user["username"],
                    "email" => $user["email"],
                    "role_id" => $user["role_id"],
                    "role_name" => $user["role_name"]
                ]
            ]);
        }

        public function register()
        {
            $data = json_decode(file_get_contents("php://input"), true);

            $username = trim($data["username"] ?? "");
            $email = trim($data["email"] ?? "");
            $password = $data["password"] ?? "";
            $roleId = intval($data["role_id"] ?? 0);

            if (
                $username === "" ||
                $email === "" ||
                $password === "" ||
                $roleId <= 0
            ){
                http_response_code(400);

                echo json_encode([
                    "success" => false,
                    "message" => "All required fields must be provided"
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

            if (strlen($password) < 8){
                http_response_code(400);

                echo json_encode([
                    "success" => false,
                    "message" => "Password must contain at least 8 chacters"
                ]);

                return;
            }

            $check = $this->db->prepare("
                    SELECT user_id
                    FROM users
                    WHERE username = ? OR email = ?
                    ");
            $check->execute([$username, $email]);

            if ( $check->fetch()){
                http_response_code(409);

                echo json_encode([
                    "success" => false,
                    "message" => "Username or email already exists"
                ]);

                return;
            }

            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $this->db->prepare("
                INSERT INTO users(
                    role_id,
                    username,
                    email,
                    password_hash
                )
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $roleId,
                $username,
                $email,
                $passwordHash
            ]);

            echo json_encode([
                "success" => true,
                "message" => "Accound created successfully",
                "user_id" => $this->db->lastInsertId()
            ]);
        }

        public function logout()
        {
            session_start();

            $_SESSION = [];

            session_destroy();

            echo json_encode([
                "success" => true,
                "message" => "Logout successful"
            ]);
        }

        public function me()
        {
            session_start();

            if(!isset($_SESSION["user_id"])){
                http_response_code(401);

                echo json_encode([
                    "success" => false,
                    "message" => "Not authenticated"
                ]);

                return;
            }

            echo json_encode([
                "success" => true,
                "user" => [
                    "user_id" => $_SESSION["user_id"],
                    "username" => $_SESSION["username"],
                    "role_id" => $_SESSION["role_id"],
                    "role_name" => $_SESSION["role_name"]
                    ]
            ]);
        }
    }