<?php

class CourseController
{
    private Course $courseModel;

    public function __construct(
        Course $courseModel
    ) {
        $this->courseModel = $courseModel;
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

        $this->courseModel
            ->createCategory($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Category created successfully"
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

        echo json_encode([
            "success" => true,
            "data" =>
                $this->courseModel
                    ->getMaterials($lessonId)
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
}