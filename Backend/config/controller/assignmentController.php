<?php

class AssignmentController
{
    private Assignment $model;

    public function __construct(
        Assignment $model
    ) {
        $this->model = $model;
    }

    public function getAll(): void
    {
        echo json_encode([
            "success" => true,
            "data" => $this->model->getAll()
        ]);
    }

    public function getById(
        int $id
    ): void {

        $assignment =
            $this->model->getById($id);

        if (!$assignment) {

            http_response_code(404);

            echo json_encode([
                "success" => false,
                "message" =>
                    "Assignment not found"
            ]);

            return;
        }

        echo json_encode([
            "success" => true,
            "data" => $assignment
        ]);
    }

    public function create(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->model->create($data);

        if (!empty($data["material_ids"]) && is_array($data["material_ids"])) {
            $this->model->setAssignmentMaterials($id, $data["material_ids"]);
        }

        echo json_encode([
            "success" => true,
            "message" =>
                "Assignment created successfully",
            "assignment_id" => $id
        ]);
    }

    public function update(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->model->update($id, $data);

        if (isset($data["material_ids"]) && is_array($data["material_ids"])) {
            $this->model->setAssignmentMaterials($id, $data["material_ids"]);
        }

        echo json_encode([
            "success" => true,
            "message" =>
                "Assignment updated successfully"
        ]);
    }


    public function materials(
        int $assignmentId
    ): void {

        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getAssignmentMaterials($assignmentId)
        ]);
    }

    public function delete(
        int $id
    ): void {

        $this->model->delete($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Assignment deleted successfully"
        ]);
    }


    public function submissions(
        int $assignmentId
    ): void {

        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getSubmissions($assignmentId)
        ]);
    }

    public function studentSubmissions(
        int $studentId
    ): void {

        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getStudentSubmissions(
                        $studentId
                    )
        ]);
    }

    public function submit(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        try {

            $id =
                $this->model
                    ->createSubmission($data);

            echo json_encode([
                "success" => true,
                "message" =>
                    "Assignment submitted successfully",
                "submission_id" => $id
            ]);

        } catch (PDOException $e) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" =>
                    "Submission already exists or is invalid"
            ]);
        }
    }

    public function grade(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->model
            ->gradeSubmission($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Submission graded successfully"
        ]);
    }


    public function progress(
        int $studentId
    ): void {

        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getProgress($studentId)
        ]);
    }

    public function saveProgress(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->model
            ->createOrUpdateProgress($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Progress updated successfully"
        ]);
    }


    public function feedback(
        int $submissionId
    ): void {

        echo json_encode([
            "success" => true,
            "data" =>
                $this->model
                    ->getFeedback($submissionId)
        ]);
    }

    public function createFeedback(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->model
                ->createFeedback($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Feedback created successfully",
            "feedback_id" => $id
        ]);
    }
}
