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