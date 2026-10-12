<?php

class CourseController
{
    private Course $courseModel;
    private Payment $paymentModel;
    private User $userModel;

    public function __construct(
        Course $courseModel,
        Payment $paymentModel,
        User $userModel
    ) {
        $this->courseModel = $courseModel;
        $this->paymentModel = $paymentModel;
        $this->userModel = $userModel;
    }


    /**
     * Gate for a Student viewing one class's content (lessons/materials).
     * Returns null when access is allowed (Administrator/Teacher always,
     * or when no class_id was given to scope against). Returns a JSON-ready
     * response array — and sets the matching HTTP status — when access
     * should be blocked, either because the student isn't enrolled in the
     * class or hasn't paid for it this month.
     */
    private function checkClassAccess(?int $classId): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $roleName = $_SESSION["role_name"] ?? null;

        if ($roleName !== "Student" || $classId === null) {
            return null;
        }

        $studentId = $this->userModel->findStudentIdByUserId(
            (int) $_SESSION["user_id"]
        );

        if (
            !$studentId ||
            !$this->courseModel->isStudentEnrolledInClass(
                $studentId,
                $classId
            )
        ) {

            http_response_code(403);

            return [
                "success" => false,
                "message" => "You are not enrolled in this class.",
                "enrolled" => false
            ];
        }

        $status = $this->paymentModel->getClassPaymentStatus(
            $studentId,
            $classId
        );

        if (!$status["paid"]) {

            http_response_code(402);

            return [
                "success" => false,
                "message" =>
                    "This class's content is locked until this month's payment is confirmed.",
                "payment_required" => true,
                "payment_status" => $status
            ];
        }

        return null;
    }


    public function categories(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->courseModel
                    ->getCategories()
        ]);
    }

    public function createCategory(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id = $this->courseModel
            ->createCategory($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Category created successfully",
            "category_id" => $id
        ]);
    }

    public function updateCategory(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->courseModel
            ->updateCategory($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Category updated successfully"
        ]);
    }

    public function deleteCategory(
        int $id
    ): void {

        $this->courseModel
            ->deleteCategory($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Category deleted successfully"
        ]);
    }


    public function courses(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->courseModel
                    ->getCourses()
        ]);
    }

    public function getCourse(
        int $id
    ): void {

        $course =
            $this->courseModel->getCourse($id);

        if (!$course) {

            http_response_code(404);

            echo json_encode([
                "success" => false,
                "message" => "Course not found"
            ]);

            return;
        }

        echo json_encode([
            "success" => true,
            "data" => $course
        ]);
    }

    public function createCourse(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->courseModel
                ->createCourse($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Course created successfully",
            "course_id" => $id
        ]);
    }

    public function updateCourse(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->courseModel
            ->updateCourse($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Course updated successfully"
        ]);
    }

    public function deleteCourse(
        int $id
    ): void {

        $this->courseModel
            ->deleteCourse($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Course deleted successfully"
        ]);
    }


    public function lessons(): void
    {
        $classId =
            isset($_GET["class_id"])
                ? (int) $_GET["class_id"]
                : null;

        $gate = $this->checkClassAccess($classId);

        if ($gate !== null) {
            echo json_encode($gate);
            return;
        }

        echo json_encode([
            "success" => true,
            "data" =>
                $this->courseModel
                    ->getLessons($classId)
        ]);
    }

    public function createLesson(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->courseModel
                ->createLesson($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Lesson created successfully",
            "lesson_id" => $id
        ]);
    }

    public function updateLesson(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->courseModel
            ->updateLesson($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Lesson updated successfully"
        ]);
    }

    public function deleteLesson(
        int $id
    ): void {

        $this->courseModel
            ->deleteLesson($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Lesson deleted successfully"
        ]);
    }


    public function materials(): void
    {
        $lessonId =
            (int) ($_GET["lesson_id"] ?? 0);

        $gate = $this->checkClassAccess(
            $this->courseModel->getLessonClassId($lessonId)
        );

        if ($gate !== null) {
            echo json_encode($gate);
            return;
        }

        echo json_encode([
            "success" => true,
            "data" =>
                $this->courseModel
                    ->getMaterials($lessonId)
        ]);
    }

    public function allMaterials(): void
    {
        $classId =
            isset($_GET["class_id"])
                ? (int) $_GET["class_id"]
                : null;

        $gate = $this->checkClassAccess($classId);

        if ($gate !== null) {
            echo json_encode($gate);
            return;
        }

        echo json_encode([
            "success" => true,
            "data" =>
                $this->courseModel
                    ->getAllMaterials($classId)
        ]);
    }

    public function createMaterial(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->courseModel
                ->createMaterial($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Learning material created successfully",
            "material_id" => $id
        ]);
    }

    public function updateMaterial(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->courseModel
            ->updateMaterial($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Learning material updated successfully"
        ]);
    }

    public function deleteMaterial(
        int $id
    ): void {

        $this->courseModel
            ->deleteMaterial($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Learning material deleted successfully"
        ]);
    }


    /**
     * Drag-and-drop (or any direct) file upload for a lesson/assignment
     * material. Saves into ./uploads/materials (a sibling of Backend/ and
     * Frontend/ — see docker-compose.yml) which Apache serves via the
     * /uploads/ alias, and hands back the public path the caller should
     * store as the material's file_path, plus a guessed material_type.
     * This only writes the file — creating the learning_materials row
     * itself is still a separate create-material call, same as a
     * pasted-link material, so both paths share one code path downstream.
     */
    public function uploadMaterialFile(): void
    {
        if (
            empty($_FILES["file"]) ||
            !isset($_FILES["file"]["error"]) ||
            $_FILES["file"]["error"] !== UPLOAD_ERR_OK
        ) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => "No file was uploaded (or the upload failed)"
            ]);

            return;
        }

        $original = $_FILES["file"]["name"];
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));

        $typeMap = [
            "pdf" => "PDF",
            "doc" => "Document",
            "docx" => "Document",
            "ppt" => "Document",
            "pptx" => "Document",
            "xls" => "Document",
            "xlsx" => "Document",
            "txt" => "Document",
            "mp4" => "Video",
            "mov" => "Video",
            "avi" => "Video",
            "webm" => "Video",
            "jpg" => "Image",
            "jpeg" => "Image",
            "png" => "Image",
            "gif" => "Image"
        ];

        if (!isset($typeMap[$ext])) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" =>
                    "That file type isn't supported. Allowed: PDF, Word/Excel/PowerPoint, text, images, and common video formats."
            ]);

            return;
        }

        // 25 MB cap — generous for lecture slides/videos without letting a
        // single upload exhaust disk space.
        if ($_FILES["file"]["size"] > 25 * 1024 * 1024) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => "That file is too large (max 25 MB)"
            ]);

            return;
        }

        $uploadsDir = dirname(__DIR__, 2) . "/uploads/materials";

        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0755, true);
        }

        $safeName = preg_replace(
            "/[^A-Za-z0-9_-]/",
            "_",
            pathinfo($original, PATHINFO_FILENAME)
        );

        $filename = $safeName . "_" . uniqid() . "." . $ext;

        $destination = $uploadsDir . "/" . $filename;

        if (!move_uploaded_file($_FILES["file"]["tmp_name"], $destination)) {

            http_response_code(500);

            echo json_encode([
                "success" => false,
                "message" => "Could not save the uploaded file"
            ]);

            return;
        }

        echo json_encode([
            "success" => true,
            "message" => "File uploaded successfully",
            "file_path" => "/uploads/materials/" . $filename,
            "material_type" => $typeMap[$ext],
            "original_name" => $original
        ]);
    }
}