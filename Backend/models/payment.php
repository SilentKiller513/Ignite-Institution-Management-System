<?php

    class payment
    {
        private $pdo;

        public function __construct($pdo)
        {
            $this->pdo = $pdo;
        }

        public function getAll()
        {
            $sql = "SELECT *
                    FROM payments p
                    INNER JOIN students s
                    ON p.studentID = s.ID
                    ORDER BY p.payment_date DESC
                    ";
            $stmt=$this->pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getById($id)
        {
            $sql = "SELECT *
                    FROM payments p
                    INNER JOIN students s
                    ON p.studentID = s.ID
                    WHERE p.ID=?";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getByStudent($studentId)
        {
            $sql = "SELECT *
                    FROM payments p
                    WHERE P.ID = ?
                    ORDER BY payment_date DESC";

            $stmt=$this->pdo->prepare($sql);
            $stmt->execute([$studentId]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function create($data)
        {
            $sql = "INSERT INTO payments
                    (
                        student_id,
                        amount,
                        payment_method,
                        payment_date,
                        status,
                        description
                    )
                    values (?,?,?,?,?,?)";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                            $data["student_id"],
                            $data["amount"],
                            $data["payment_method"],
                            $data["payment_date"],
                            $data["status"] ?? "paid",
                            $data["description"] ?? null
                            ]);
            
            return $this->pdo->lastInsertId();
                            
        }

        public function update($id, $data)
        {
            $sql = "UPDATE payments
                    SET
                        student_id = ?,,
                        amount = ?,
                        payment_method = ?,
                        payment_date = ?,
                        status = ?,
                        description = ?
                    WHERE id = ?
            ";

            $stmt = $this->pdo->prepare($sql);

            return $stmt->execute([
                $data["student_id"],
                $data["amount"],
                $data["payment_method"],
                $data["payment_date"],
                $data["status"],
                $data["description"] ?? null,
                $id
            ]);
        }

        public function delete($id)
        {
            $sql = "DELETE FROM payments WHERE id = ?";

            $stmt = $this->pdo->prepare($sql);

            return $stmt->execute([$id]);
        }
    }