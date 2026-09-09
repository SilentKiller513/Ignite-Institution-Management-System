<?php

class Course
{

    private PDO $db;


    public function __construct(PDO $db)
    {
        $this->db = $db;
    }



    /*
    ======================================
    COURSE MANAGEMENT
    ======================================
    */


    public function getCourses(): array
    {

        $sql = "

        SELECT

            c.*,

            COUNT(s.subject_id) AS subject_count


        FROM courses c


        LEFT JOIN subjects s

        ON c.course_id=s.course_id


        GROUP BY c.course_id


        ORDER BY c.course_id DESC


        ";


        $stmt=$this->db->prepare($sql);


        $stmt->execute();


        return $stmt->fetchAll();

    }






    public function getCourse(
        int $id
    ): ?array
    {


        $stmt=$this->db->prepare(

        "

        SELECT *

        FROM courses

        WHERE course_id=?


        "

        );


        $stmt->execute([$id]);


        $course=$stmt->fetch();


        return $course ?: null;

    }







    public function createCourse(
        array $data
    ): int
    {


        $stmt=$this->db->prepare(

        "

        INSERT INTO courses


        (

            course_name,

            course_code,

            description,

            duration,

            status


        )


        VALUES

        (?, ?, ?, ?, ?)


        "

        );



        $stmt->execute([


            $data["course_name"],

            $data["course_code"],

            $data["description"],

            $data["duration"],

            $data["status"] ?? "Active"


        ]);



        return $this->db->lastInsertId();

    }








    public function updateCourse(
        int $id,
        array $data
    ): bool
    {


        $stmt=$this->db->prepare(

        "

        UPDATE courses


        SET


            course_name=?,

            course_code=?,

            description=?,

            duration=?,

            status=?


        WHERE course_id=?


        "

        );



        return $stmt->execute([


            $data["course_name"],

            $data["course_code"],

            $data["description"],

            $data["duration"],

            $data["status"],

            $id


        ]);

    }







    public function deleteCourse(
        int $id
    ): bool
    {


        $stmt=$this->db->prepare(

        "

        DELETE FROM courses

        WHERE course_id=?


        "

        );


        return $stmt->execute([$id]);

    }







    /*
    ======================================
    SUBJECT ASSIGNMENT
    ======================================
    */



    public function getCourseSubjects(
        int $courseId
    ): array
    {


        $stmt=$this->db->prepare(

        "

        SELECT *

        FROM subjects

        WHERE course_id=?


        ORDER BY subject_id DESC


        "

        );


        $stmt->execute([$courseId]);


        return $stmt->fetchAll();

    }







    public function assignSubject(
        array $data
    ): bool
    {


        $stmt=$this->db->prepare(

        "

        UPDATE subjects


        SET course_id=?


        WHERE subject_id=?


        "

        );



        return $stmt->execute([


            $data["course_id"],

            $data["subject_id"]


        ]);

    }








    public function removeSubject(
        int $subjectId
    ): bool
    {


        $stmt=$this->db->prepare(

        "

        UPDATE subjects


        SET course_id=NULL


        WHERE subject_id=?


        "

        );


        return $stmt->execute([$subjectId]);

    }








    /*
    ======================================
    SEARCH COURSE
    ======================================
    */



    public function searchCourses(
        string $keyword
    ): array
    {


        $stmt=$this->db->prepare(

        "

        SELECT *


        FROM courses


        WHERE


        course_name LIKE ?


        OR course_code LIKE ?



        "

        );


        $search="%".$keyword."%";



        $stmt->execute([

            $search,

            $search

        ]);



        return $stmt->fetchAll();

    }







    /*
    ======================================
    COURSE REPORT
    ======================================
    */



    public function courseStatistics(): array
    {


        $sql="

        SELECT


        COUNT(course_id)

        AS total_courses,



        SUM(

            CASE

            WHEN status='Active'

            THEN 1

            ELSE 0

            END

        )

        AS active_courses



        FROM courses



        ";



        $stmt=$this->db->prepare($sql);


        $stmt->execute();


        return $stmt->fetch();

    }



}
