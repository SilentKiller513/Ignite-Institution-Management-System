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
    responce TEXT,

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