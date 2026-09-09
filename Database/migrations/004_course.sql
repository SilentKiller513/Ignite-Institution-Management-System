CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    course_name VARCHAR(150) NOT NULL,
    course_code VARCHAR(30) NOT NULL UNIQUE,
    description TEXT,
    duration VARCHAR(50),
    fee DECIMAL(10,2),
    status ENUM('Active', 'Inactive') DEFAULT 'Active',

    CONSTRAINT fk_courses_category
        FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);

CREATE TABLE classes (
    class_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    teacher_id INT NOT NULL,
    classroom_id INT NULL,
    class_name VARCHAR(100) NOT NULL,
    class_code VARCHAR(30) NOT NULL UNIQUE,
    start_date DATE,
    end_date DATE,
    capacity INT,
    status ENUM('Active', 'Inactive', 'Completed') DEFAULT 'Active',

    CONSTRAINT fk_classes_course
        FOREIGN KEY (course_id)
        REFERENCES courses(course_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_classes_teacher
        FOREIGN KEY (teacher_id)
        REFERENCES teachers(teacher_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_classes_classroom
        FOREIGN KEY (classroom_id)
        REFERENCES classrooms(classroom_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);

CREATE TABLE lessons (
    lesson_id INT AUTO_INCREMENT PRIMARY KEY,

    class_id INT NOT NULL,
    teacher_id INT NOT NULL,

    lesson_title VARCHAR(150) NOT NULL,
    description TEXT,

    lesson_date DATE,

    status ENUM('Scheduled', 'Completed', 'Cancelled') DEFAULT 'Scheduled',

    CONSTRAINT fk_lessons_class
        FOREIGN KEY (class_id)
        REFERENCES classes(class_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_lessons_teacher
        FOREIGN KEY (teacher_id)
        REFERENCES teachers(teacher_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

CREATE TABLE categories (
    category_id INT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);

CREATE TABLE learning_materials (
    material_id INT AUTO_INCREMENT PRIMARY KEY,

    lesson_id INT NOT NULL,
    uploaded_by INT NOT NULL,

    title VARCHAR(150) NOT NULL,

    material_type ENUM('PDF', 'Document', 'Video', 'Image', 'Link') NOT NULL,

    file_path VARCHAR(255),

    uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    status ENUM('Active', 'Inactive') DEFAULT 'Active',

    CONSTRAINT fk_materials_lesson
        FOREIGN KEY (lesson_id)
        REFERENCES lessons(lesson_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_materials_user
        FOREIGN KEY (uploaded_by)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);
