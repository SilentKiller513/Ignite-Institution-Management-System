<?php

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByEmail(string $email): ?array
    {
        $sql = "
            SELECT
                u.user_id,
                u.role_id,
                u.username,
                u.email,
                u.password_hash,
                u.status,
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

        return $user ?: null;
    }

    public function findById(int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                u.user_id,
                u.role_id,
                u.username,
                u.email,
                u.status,
                r.role_name
            FROM users u
            INNER JOIN roles r
                ON u.role_id = r.role_id
            WHERE u.user_id = ?
        ");

        $stmt->execute([$userId]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function usernameOrEmailExists(
        string $username,
        string $email
    ): bool {

        $stmt = $this->db->prepare("
            SELECT user_id
            FROM users
            WHERE username = ? OR email = ?
            LIMIT 1
        ");

        $stmt->execute([$username, $email]);

        return (bool) $stmt->fetch();
    }

    public function create(
        int $roleId,
        string $username,
        string $email,
        string $passwordHash
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO users
            (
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

        return (int) $this->db->lastInsertId();
    }

    public function updateLastLogin(int $userId): void
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET last_login = NOW()
            WHERE user_id = ?
        ");

        $stmt->execute([$userId]);
    }

    public function getRoleIdByName(string $roleName): ?int
    {
        $stmt = $this->db->prepare("
            SELECT role_id
            FROM roles
            WHERE role_name = ?
            AND status = TRUE
            LIMIT 1
        ");

        $stmt->execute([$roleName]);

        $result = $stmt->fetch();

        return $result
            ? (int) $result["role_id"]
            : null;
    }
}