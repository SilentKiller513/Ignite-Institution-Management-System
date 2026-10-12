CREATE DATABASE IF NOT EXISTS ignite;
USE ignite;

CREATE TABLE roles (
    role_id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255),
    status BOOLEAN DEFAULT TRUE
);

CREATE TABLE permissions (
    permission_id INT AUTO_INCREMENT PRIMARY KEY,
    permission_name VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255)
);

CREATE TABLE role_permissions (
    role_id INT NOT NULL,
    permission_id INT NOT NULL,

    PRIMARY KEY(role_id,permission_id),

    CONSTRAINT fk_role_permissions_role
        FOREIGN KEY (role_id)
        REFERENCES roles(role_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_role_permissions_permission
        FOREIGN KEY (permission_id)
        REFERENCES permissions(permission_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    role_id INT NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_login DATETIME NULL,

    CONSTRAINT fk_user_roles
        FOREIGN KEY (role_id)
        REFERENCES roles(role_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    student_number VARCHAR(20) NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender VARCHAR(20) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT,
    registration_date DATE DEFAULT (CURRENT_DATE),
    status ENUM('Active', 'Inactive') DEFAULT 'Active',

    CONSTRAINT fk_student_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE teachers (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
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

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);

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

CREATE TABLE subjects (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(20) NOT NULL,
    subject_code VARCHAR(20) NOT NULL UNIQUE,
    description TEXT,
    status BOOLEAN DEFAULT TRUE
);

CREATE TABLE course_subjects (
    course_id INT NOT NULL,
    subject_id INT NOT NULL,

    PRIMARY KEY(course_id, subject_id),

    CONSTRAINT fk_course_subjects_course
        FOREIGN KEY (course_id)
        REFERENCES courses(course_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_course_subjects_subject
        FOREIGN KEY (subject_id)
        REFERENCES subjects(subject_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE classrooms (
    classroom_id INT AUTO_INCREMENT PRIMARY KEY,
    room_name VARCHAR(50) NOT NULL UNIQUE,
    capacity INT,
    location VARCHAR(100),
    status ENUM('Available', 'Unavailable') DEFAULT 'Available'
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

CREATE TABLE enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    class_id INT NOT NULL,
    enrollment_date DATE DEFAULT (CURRENT_DATE),
    status ENUM('Active', 'Inactive', 'Completed', 'Dropped') DEFAULT 'Active',

    CONSTRAINT fk_enrollments_student
        FOREIGN KEY (student_id)
        REFERENCES students(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_enrollments_class
        FOREIGN KEY (class_id)
        REFERENCES classes(class_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    UNIQUE (student_id, class_id)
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

CREATE TABLE attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    timetable_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('Present','Absent','Late') NOT NULL,
    remarks VARCHAR(255),

    CONSTRAINT fk_attendance_student
        FOREIGN KEY (student_id)
        REFERENCES students(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_attendance_timetable
        FOREIGN KEY (timetable_id)
        REFERENCES timetables(timetable_id)
        ON DELETE CASCADE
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

-- Materials a teacher attaches to an assignment when creating/editing it
-- (reuses the same learning_materials rows used for lessons — a teacher
-- picks from the class's existing materials, or uploads a fresh one which
-- becomes a learning_materials row under a lesson they choose).
CREATE TABLE assignment_materials (
    assignment_id INT NOT NULL,
    material_id INT NOT NULL,

    PRIMARY KEY (assignment_id, material_id),

    CONSTRAINT fk_am_assignment
        FOREIGN KEY (assignment_id)
        REFERENCES assignments(assignment_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_am_material
        FOREIGN KEY (material_id)
        REFERENCES learning_materials(material_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE submissions (
    submission_id INT AUTO_INCREMENT PRIMARY KEY,

    assignment_id INT NOT NULL,
    student_id INT NOT NULL,

    file_path VARCHAR(255),

    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    marks DECIMAL(5,2),

    status ENUM('Submitted', 'Late', 'Graded', 'Returned') DEFAULT 'Submitted',

    CONSTRAINT fk_submissions_assignment
        FOREIGN KEY (assignment_id)
        REFERENCES assignments(assignment_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_submissions_student
        FOREIGN KEY (student_id)
        REFERENCES students(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    UNIQUE (assignment_id, student_id)
);

CREATE TABLE progress (
    progress_id INT AUTO_INCREMENT PRIMARY KEY,

    student_id INT NOT NULL,
    class_id INT NOT NULL,

    completion_percentage DECIMAL(5,2) DEFAULT 0.00,
    average_marks DECIMAL(5,2) DEFAULT 0.00,

    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_progress_student
        FOREIGN KEY (student_id)
        REFERENCES students(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_progress_class
        FOREIGN KEY (class_id)
        REFERENCES classes(class_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    UNIQUE (student_id, class_id)
);

CREATE TABLE assignment_feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,

    submission_id INT NOT NULL,
    teacher_id INT NOT NULL,

    feedback_text TEXT,

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_assignment_feedback_submission
        FOREIGN KEY (submission_id)
        REFERENCES submissions(submission_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_assignment_feedback_teacher
        FOREIGN KEY (teacher_id)
        REFERENCES teachers(teacher_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

CREATE TABLE fee_packages (
    package_id INT AUTO_INCREMENT PRIMARY KEY,

    class_id INT NOT NULL,

    package_name VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,

    description TEXT,

    status ENUM('Active', 'Inactive') DEFAULT 'Active',

    CONSTRAINT fk_fee_package_class
        FOREIGN KEY (class_id)
        REFERENCES classes(class_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,

    student_id INT NOT NULL,
    package_id INT NOT NULL,

    amount DECIMAL(10,2) NOT NULL,
    payment_date DATE DEFAULT (CURRENT_DATE),
    payment_method VARCHAR(30),
    transaction_reference VARCHAR(100) UNIQUE,

    -- Billing period this payment covers, always normalised to the 1st of
    -- the month (e.g. 2026-09-01 for September 2026). A class's content is
    -- only unlocked for a student when a Completed payment exists with
    -- for_month = the current month, so this is what "paid for the month"
    -- actually checks against — payment_date alone can't answer that,
    -- since a payment could be made late or in advance.
    for_month DATE NOT NULL,

    status ENUM('Pending', 'Completed', 'Failed', 'Refunded') DEFAULT 'Pending',

    CONSTRAINT fk_payments_student
        FOREIGN KEY (student_id)
        REFERENCES students(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_payments_package
        FOREIGN KEY (package_id)
        REFERENCES fee_packages(package_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

CREATE TABLE invoices (
    invoice_id INT AUTO_INCREMENT PRIMARY KEY,

    student_id INT NOT NULL,
    payment_id INT NOT NULL,

    invoice_number VARCHAR(50) UNIQUE,
    issue_date DATE DEFAULT (CURRENT_DATE),
    total_amount DECIMAL(10,2) NOT NULL,

    status ENUM('Issued', 'Paid', 'Cancelled') DEFAULT 'Issued',

    CONSTRAINT fk_invoice_student
        FOREIGN KEY (student_id)
        REFERENCES students(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_invoice_payment
        FOREIGN KEY (payment_id)
        REFERENCES payments(payment_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

CREATE TABLE feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,

    student_id INT NOT NULL,
    class_id INT NOT NULL,

    rating INT NOT NULL,

    feedback_text TEXT,
    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    status ENUM('Pending', 'Reviewed') DEFAULT 'Pending',

    CONSTRAINT fk_feedback_student
        FOREIGN KEY (student_id)
        REFERENCES students(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_feedback_class
        FOREIGN KEY (class_id)
        REFERENCES classes(class_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT chk_feedback_rating
        CHECK (rating BETWEEN 1 AND 5)
);

CREATE TABLE complaints (
    complaint_id INT AUTO_INCREMENT PRIMARY KEY,

    student_id INT NOT NULL,

    category VARCHAR(50),
    subject VARCHAR(150) NOT NULL,
    description TEXT,
    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    response TEXT,

    responded_by INT NULL,
    responded_at DATETIME NULL,

    status ENUM('Pending', 'Under Review', 'In Progress', 'Resolved', 'Rejected') DEFAULT 'Pending',

    CONSTRAINT fk_complaint_student
        FOREIGN KEY (student_id)
        REFERENCES students(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_complaint_responder
        FOREIGN KEY (responded_by)
        REFERENCES users(user_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);

CREATE TABLE announcements (
    announcement_id INT AUTO_INCREMENT PRIMARY KEY,

    created_by INT NOT NULL,

    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,

    target_role INT NULL,
    publish_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    expiry_date DATETIME NULL,

    status ENUM('Draft', 'Published', 'Expired') DEFAULT 'Draft',

    CONSTRAINT fk_announcements_creator
        FOREIGN KEY (created_by)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_announcements_role
        FOREIGN KEY (target_role)
        REFERENCES roles(role_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);

CREATE TABLE notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,

    notification_type VARCHAR(50),
    is_read BOOLEAN DEFAULT FALSE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_notification_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE activity_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),

    record_id INT,
    description TEXT,
    ip_address VARCHAR(45),
    
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_activity_log_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);


CREATE INDEX idx_users_role
    ON users(role_id);

CREATE INDEX idx_students_user
    ON students(user_id);

CREATE INDEX idx_teacher_user
    ON teachers(user_id);

CREATE INDEX idx_classes_course
    ON classes(course_id);

CREATE INDEX idx_classes_teacher
    ON classes(teacher_id);

CREATE INDEX idx_enrollment_student
    ON enrollments(student_id);

CREATE INDEX idx_enrollment_class
    ON enrollments(class_id);

CREATE INDEX idx_payments_student_month
    ON payments(student_id, for_month, status);

CREATE INDEX idx_timetable_class
    ON timetables(class_id);

CREATE INDEX idx_timetable_teacher
    ON timetables(teacher_id);

CREATE INDEX idx_attendance_student
    ON attendance(student_id);

CREATE INDEX idx_attendance_timetable
    ON attendance(timetable_id);

CREATE INDEX idx_lessons_class
    ON lessons(class_id);

CREATE INDEX idx_assignments_class
    ON assignments(class_id);

CREATE INDEX idx_submissions_student
    ON submissions(student_id);

CREATE INDEX idx_progress_student
    ON progress(student_id);

CREATE INDEX idx_payments_student
    ON payments(student_id);

CREATE INDEX idx_payments_package
    ON payments(package_id);

CREATE INDEX idx_feedback_student
    ON feedback(student_id);

CREATE INDEX idx_complaints_student
    ON complaints(student_id);

CREATE INDEX idx_notifications_user
    ON notifications(user_id);

CREATE INDEX idx_activity_logs_user
    ON activity_logs(user_id);

CREATE INDEX idx_activity_logs_created
    ON activity_logs(created_at);

CREATE INDEX idx_assignment_materials_material
    ON assignment_materials(material_id);
