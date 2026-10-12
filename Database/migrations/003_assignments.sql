CREATE TABLE assignments (
    assignment_id INT AUTO_INCREMENT PRIMARY KEY,

    class_id INT NOT NULL,
    teacher_id INT NOT NULL,

    title VARCHAR(150) NOT NULL,
    description TEXT,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    max_marks INT NOT NULL,

    status ENUM('Draft', 'Published', 'Closed') DEFAULT 'Draft',

    CONSTRAINT fk_assignments_class
        FOREIGN KEY (class_id)
        REFERENCES classes(class_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_assignments_teacher
        FOREIGN KEY (teacher_id)
        REFERENCES teachers(teacher_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);
