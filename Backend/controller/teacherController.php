<?php

class TeacherController
{
    private Teacher $teacherModel;

    public function __construct(
        Teacher $teacherModel
    ) {
        $this->teacherModel = $teacherModel;
    }

    public function getTeachers(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->teacherModel->getAll()
        ]);
    }

    public function getTeacher(
        int $id
    ): void {

        $teacher =
            $this->teacherModel->getById($id);

        if (!$teacher) {

            http_response_code(404);

            echo json_encode([
                "success" => false,
                "message" => "Teacher not found"
            ]);

            return;
        }

        echo json_encode([
            "success" => true,
            "data" => $teacher
        ]);
    }

    public function createTeacher(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        try {

            $id = $this->teacherModel->create($data);

            echo json_encode([
                "success" => true,
                "message" =>
                    "Teacher created successfully",
                "teacher_id" => $id
            ]);

        } catch (PDOException $e) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" =>
                    "Unable to create teacher"
            ]);
        }
    }

    public function updateTeacher(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->teacherModel->update(
            $id,
            $data
        );

        echo json_encode([
            "success" => true,
            "message" =>
                "Teacher updated successfully"
        ]);
    }

    public function deleteTeacher(
        int $id
    ): void {

        $this->teacherModel->delete($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Teacher deleted successfully"
        ]);
    }


    public function subjects(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->teacherModel
                    ->getSubjects()
        ]);
    }

    public function createSubject(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->teacherModel
                ->createSubject($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Subject created successfully",
            "subject_id" => $id
        ]);
    }

    public function updateSubject(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->teacherModel
            ->updateSubject($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Subject updated successfully"
        ]);
    }

    public function deleteSubject(
        int $id
    ): void {

        $this->teacherModel
            ->deleteSubject($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Subject deleted successfully"
        ]);
    }


    public function classrooms(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->teacherModel
                    ->getClassrooms()
        ]);
    }

    public function createClassroom(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->teacherModel
                ->createClassroom($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Classroom created successfully",
            "classroom_id" => $id
        ]);
    }

    public function updateClassroom(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->teacherModel
            ->updateClassroom($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Classroom updated successfully"
        ]);
    }

    public function deleteClassroom(
        int $id
    ): void {

        $this->teacherModel
            ->deleteClassroom($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Classroom deleted successfully"
        ]);
    }


    public function classes(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->teacherModel
                    ->getClasses()
        ]);
    }

    public function createClass(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->teacherModel
                ->createClass($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Class created successfully",
            "class_id" => $id
        ]);
    }

    public function updateClass(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->teacherModel
            ->updateClass($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Class updated successfully"
        ]);
    }

    public function deleteClass(
        int $id
    ): void {

        $this->teacherModel
            ->deleteClass($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Class deleted successfully"
        ]);
    }


    public function timetable(): void
    {
        echo json_encode([
            "success" => true,
            "data" =>
                $this->teacherModel
                    ->getTimetable()
        ]);
    }

    public function createTimetable(): void
    {
        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $id =
            $this->teacherModel
                ->createTimetable($data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Timetable created successfully",
            "timetable_id" => $id
        ]);
    }

    public function updateTimetable(
        int $id
    ): void {

        $data = json_decode(
            file_get_contents("php://input"),
            true
        );

        $this->teacherModel
            ->updateTimetable($id, $data);

        echo json_encode([
            "success" => true,
            "message" =>
                "Timetable updated successfully"
        ]);
    }

    public function deleteTimetable(
        int $id
    ): void {

        $this->teacherModel
            ->deleteTimetable($id);

        echo json_encode([
            "success" => true,
            "message" =>
                "Timetable deleted successfully"
        ]);
    }
}