<?php

class Payment
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }


    /* =========================
       FEE PACKAGES
       ========================= */

    public function getPackages(): array
    {
        $stmt = $this->db->query("
            SELECT
                fp.*,
                c.class_name,
                c.class_code
            FROM fee_packages fp
            INNER JOIN classes c
                ON fp.class_id = c.class_id
            ORDER BY fp.package_id DESC
        ");

        return $stmt->fetchAll();
    }

    public function createPackage(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO fee_packages
            (
                class_id,
                package_name,
                amount,
                description
            )
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["class_id"],
            $data["package_name"],
            $data["amount"],
            $data["description"] ?? null
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updatePackage(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE fee_packages
            SET
                class_id = ?,
                package_name = ?,
                amount = ?,
                description = ?,
                status = ?
            WHERE package_id = ?
        ");

        return $stmt->execute([
            $data["class_id"],
            $data["package_name"],
            $data["amount"],
            $data["description"] ?? null,
            $data["status"] ?? "Active",
            $id
        ]);
    }

    public function deletePackage(
        int $id
    ): bool {

        $stmt = $this->db->prepare("
            DELETE FROM fee_packages
            WHERE package_id = ?
        ");

        return $stmt->execute([$id]);
    }


    /* =========================
       PAYMENTS
       ========================= */

    public function getPayments(): array
    {
        $stmt = $this->db->query("
            SELECT
                p.*,
                s.student_number,
                CONCAT(
                    s.first_name,
                    ' ',
                    s.last_name
                ) AS student_name,
                fp.package_name

            FROM payments p

            INNER JOIN students s
                ON p.student_id = s.student_id

            INNER JOIN fee_packages fp
                ON p.package_id = fp.package_id

            ORDER BY p.payment_date DESC
        ");

        return $stmt->fetchAll();
    }

    public function getStudentPayments(
        int $studentId
    ): array {

        $stmt = $this->db->prepare("
            SELECT
                p.*,
                fp.package_name

            FROM payments p

            INNER JOIN fee_packages fp
                ON p.package_id = fp.package_id

            WHERE p.student_id = ?

            ORDER BY p.payment_date DESC
        ");

        $stmt->execute([$studentId]);

        return $stmt->fetchAll();
    }

    public function createPayment(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO payments
            (
                student_id,
                package_id,
                amount,
                payment_method,
                transaction_reference,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["student_id"],
            $data["package_id"],
            $data["amount"],
            $data["payment_method"] ?? null,
            $data["transaction_reference"] ?? null,
            $data["status"] ?? "Pending"
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updatePayment(
        int $id,
        array $data
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE payments
            SET
                amount = ?,
                payment_method = ?,
                transaction_reference = ?,
                status = ?
            WHERE payment_id = ?
        ");

        return $stmt->execute([
            $data["amount"],
            $data["payment_method"] ?? null,
            $data["transaction_reference"] ?? null,
            $data["status"] ?? "Pending",
            $id
        ]);
    }


    /* =========================
       INVOICES
       ========================= */

    public function getInvoices(): array
    {
        $stmt = $this->db->query("
            SELECT
                i.*,
                s.student_number,
                CONCAT(
                    s.first_name,
                    ' ',
                    s.last_name
                ) AS student_name

            FROM invoices i

            INNER JOIN students s
                ON i.student_id = s.student_id

            ORDER BY i.issue_date DESC
        ");

        return $stmt->fetchAll();
    }

    public function createInvoice(
        array $data
    ): int {

        $invoiceNumber =
            "INV-" . date("YmdHis");

        $stmt = $this->db->prepare("
            INSERT INTO invoices
            (
                student_id,
                payment_id,
                invoice_number,
                total_amount,
                status
            )
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["student_id"],
            $data["payment_id"],
            $invoiceNumber,
            $data["total_amount"],
            $data["status"] ?? "Issued"
        ]);

        return (int) $this->db->lastInsertId();
    }


    /* =========================
       COMPLAINTS
       ========================= */

    public function getComplaints(): array
    {
        $stmt = $this->db->query("
            SELECT
                c.*,
                s.student_number,
                CONCAT(
                    s.first_name,
                    ' ',
                    s.last_name
                ) AS student_name,
                u.username AS responder

            FROM complaints c

            INNER JOIN students s
                ON c.student_id = s.student_id

            LEFT JOIN users u
                ON c.responded_by = u.user_id

            ORDER BY c.submitted_at DESC
        ");

        return $stmt->fetchAll();
    }

    public function getStudentComplaints(
        int $studentId
    ): array {

        $stmt = $this->db->prepare("
            SELECT *
            FROM complaints
            WHERE student_id = ?
            ORDER BY submitted_at DESC
        ");

        $stmt->execute([$studentId]);

        return $stmt->fetchAll();
    }

    public function createComplaint(
        array $data
    ): int {

        $stmt = $this->db->prepare("
            INSERT INTO complaints
            (
                student_id,
                category,
                subject,
                description
            )
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $data["student_id"],
            $data["category"] ?? null,
            $data["subject"],
            $data["description"] ?? null
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function respondComplaint(
        int $id,
        array $data,
        int $userId
    ): bool {

        $stmt = $this->db->prepare("
            UPDATE complaints
            SET
                responce = ?,
                responded_by = ?,
                responded_at = NOW(),
                status = ?
            WHERE complaint_id = ?
        ");

        return $stmt->execute([
            $data["responce"],
            $userId,
            $data["status"],
            $id
        ]);
    }
}