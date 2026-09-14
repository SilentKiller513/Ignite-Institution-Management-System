<?php


class TeacherController
{


    private Teacher $model;



    public function __construct(
        Teacher $model
    )
    {

        $this->model=$model;

    }





    // Teachers


    public function teachers()
    {

        echo json_encode([

            "success"=>true,

            "data"=>$this->model
                ->getTeachers()

        ]);

    }





    public function getTeacher(
        int $id
    )
    {


        echo json_encode([

            "success"=>true,

            "data"=>$this->model
                ->getTeacher($id)

        ]);

    }






    public function createTeacher()
    {

        $data=json_decode(

            file_get_contents(
                "php://input"
            ),

            true

        );


        $this->model
            ->createTeacher($data);



        echo json_encode([

            "success"=>true,

            "message"=>"Teacher created"

        ]);

    }







    public function updateTeacher(
        int $id
    )
    {

        $data=json_decode(

            file_get_contents(
                "php://input"
            ),

            true

        );



        $this->model
            ->updateTeacher(
                $id,
                $data
            );



        echo json_encode([

            "success"=>true

        ]);

    }







    public function deleteTeacher(
        int $id
    )
    {


        $this->model
            ->deleteTeacher($id);


        echo json_encode([

            "success"=>true

        ]);

    }







    // Subjects


    public function subjects()
    {

        echo json_encode([

            "success"=>true,

            "data"=>$this->model
                ->getSubjects()

        ]);

    }






    public function createSubject()
    {

        $data=json_decode(

            file_get_contents(
                "php://input"
            ),

            true

        );


        $id=$this->model
            ->createSubject($data);



        echo json_encode([

            "success"=>true,

            "id"=>$id

        ]);

    }






    // Classrooms


    public function classrooms()
    {

        echo json_encode([

            "success"=>true,

            "data"=>$this->model
                ->getClassrooms()

        ]);

    }







    public function createClassroom()
    {

        $data=json_decode(

            file_get_contents(
                "php://input"
            ),

            true

        );


        $this->model
            ->createClassroom($data);


        echo json_encode([

            "success"=>true

        ]);

    }







    // Classes


    public function classes()
    {

        echo json_encode([

            "success"=>true,

            "data"=>$this->model
                ->getClasses()

        ]);

    }







    public function createClass()
    {

        $data=json_decode(

            file_get_contents(
                "php://input"
            ),

            true

        );


        $this->model
            ->createClass($data);



        echo json_encode([

            "success"=>true

        ]);

    }







    // Timetable


    public function timetable()
    {

        echo json_encode([

            "success"=>true,

            "data"=>$this->model
                ->getTimetable()

        ]);

    }






    public function createTimetable()
    {

        $data=json_decode(

            file_get_contents(
                "php://input"
            ),

            true

        );



        $this->model
            ->createTimetable($data);



        echo json_encode([

            "success"=>true,

            "message"=>"Timetable created"

        ]);

    }


}