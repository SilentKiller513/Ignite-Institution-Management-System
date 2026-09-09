CREATE TABLE teachers (
    teacher_id INT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    employee_number VARCHAR(20) NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    specialization VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    status ENUM('Active', 'Inactive', 'Suspended') DEFAULT 'Active',

    CONSTRAINT fk_teachers_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE subjects (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(20) NOT NULL,
    subject_code VARCHAR(20) NOT NULL UNIQUE,
    description TEXT,
    status BOOLEAN DEFAULT TRUE
);

CREATE TABLE classrooms (
    classroom_id INT AUTO_INCREMENT PRIMARY KEY,
    room_name VARCHAR(50) NOT NULL UNIQUE,
    capacity INT,
    location VARCHAR(100),
    status ENUM('Available', 'Unavailable') DEFAULT 'Available'
);

CREATE TABLE timetables (
    timetable_id INT AUTO_INCREMENT PRIMARY KEY,

    class_id INT NOT NULL,
    subject_id INT NULL,
    teacher_id INT NOT NULL,
    classroom_id INT NULL,

    day_of_week ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday') NOT NULL,

    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    status ENUM('Active', 'Inactive') DEFAULT 'Active',

    CONSTRAINT fk_timetables_class
        FOREIGN KEY (class_id)
        REFERENCES classes(class_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_timetables_subject
        FOREIGN KEY (subject_id)
        REFERENCES subjects(subject_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,

    CONSTRAINT fk_timetables_teacher
        FOREIGN KEY (teacher_id)
        REFERENCES teachers(teacher_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_timetables_classrooms
        FOREIGN KEY (classroom_id)
        REFERENCES classrooms(classroom_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);