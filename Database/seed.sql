USE ignite;

-- ============================================================
-- 1. ROLES
-- ============================================================

INSERT INTO roles (role_id, role_name, description, status)
VALUES
(1, 'Administrator', 'System administrator with full access', TRUE),
(2, 'Teacher', 'Teacher who manages classes and students', TRUE),
(3, 'Student', 'Student who accesses courses and learning resources', TRUE);


-- ============================================================
-- 2. PERMISSIONS
-- ============================================================

INSERT INTO permissions
    (permission_id, permission_name, description)
VALUES
(1, 'student_view', 'View student information'),
(2, 'student_create', 'Create student records'),
(3, 'student_update', 'Update student records'),
(4, 'student_delete', 'Delete student records'),
(5, 'enrollment_view', 'View enrollments'),
(6, 'enrollment_create', 'Create enrollments'),
(7, 'enrollment_update', 'Update enrollments'),
(8, 'attendance_view', 'View attendance'),
(9, 'attendance_create', 'Record attendance'),
(10, 'attendance_update', 'Update attendance'),
(11, 'attendance_delete', 'Delete attendance'),
(12, 'teacher_view', 'View teacher information'),
(13, 'course_view', 'View course information'),
(14, 'assignment_view', 'View assignments'),
(15, 'payment_view', 'View payment information');


-- ============================================================
-- 3. ROLE PERMISSIONS
-- ============================================================

-- Administrator gets all permissions

INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, permission_id
FROM permissions;


-- Teacher permissions

INSERT INTO role_permissions (role_id, permission_id)
VALUES
(2, 1),
(2, 5),
(2, 7),
(2, 8),
(2, 9),
(2, 10),
(2, 11),
(2, 12),
(2, 13),
(2, 14);


-- Student permissions

INSERT INTO role_permissions (role_id, permission_id)
VALUES
(3, 1),
(3, 5),
(3, 8),
(3, 13),
(3, 14),
(3, 15);


-- ============================================================
-- 4. USERS
-- ============================================================

-- Password for all demo accounts:
-- Password@123

INSERT INTO users
    (user_id, role_id, username, email, password_hash, status)
VALUES

-- Administrator
(1, 1, 'admin', 'admin@ignite.lk',
 '$2y$12$OGdsTSTNqm2YEi37NcTeQurNCWftpanJcU75/BSPAzh7ZbhuPu8wa',
 'Active'),

-- Teachers
(2, 2, 'teacher01', 'kasun@ignite.lk',
 '$2y$12$OGdsTSTNqm2YEi37NcTeQurNCWftpanJcU75/BSPAzh7ZbhuPu8wa',
 'Active'),

(3, 2, 'teacher02', 'nimal@ignite.lk',
 '$2y$12$OGdsTSTNqm2YEi37NcTeQurNCWftpanJcU75/BSPAzh7ZbhuPu8wa',
 'Active'),

-- Students
(4, 3, 'student01', 'amal@gmail.com',
 '$2y$12$OGdsTSTNqm2YEi37NcTeQurNCWftpanJcU75/BSPAzh7ZbhuPu8wa',
 'Active'),

(5, 3, 'student02', 'kamal@gmail.com',
 '$2y$12$OGdsTSTNqm2YEi37NcTeQurNCWftpanJcU75/BSPAzh7ZbhuPu8wa',
 'Active'),

(6, 3, 'student03', 'nimal@gmail.com',
 '$2y$12$OGdsTSTNqm2YEi37NcTeQurNCWftpanJcU75/BSPAzh7ZbhuPu8wa',
 'Active'),

(7, 3, 'student04', 'saman@gmail.com',
 '$2y$12$OGdsTSTNqm2YEi37NcTeQurNCWftpanJcU75/BSPAzh7ZbhuPu8wa',
 'Active'),

(8, 3, 'student05', 'kasuni@gmail.com',
 '$2y$12$OGdsTSTNqm2YEi37NcTeQurNCWftpanJcU75/BSPAzh7ZbhuPu8wa',
 'Active');


-- ============================================================
-- 5. STUDENTS
-- ============================================================

INSERT INTO students
    (
        student_id,
        user_id,
        student_number,
        first_name,
        last_name,
        date_of_birth,
        gender,
        phone,
        address,
        registration_date,
        status
    )
VALUES

(1, 4, 'STU20260001',
 'Amal', 'Perera',
 '2007-03-15',
 'Male',
 '0712345678',
 'Colombo',
 '2026-01-10',
 'Active'),

(2, 5, 'STU20260002',
 'Kamal', 'Fernando',
 '2006-08-22',
 'Male',
 '0723456789',
 'Gampaha',
 '2026-01-11',
 'Active'),

(3, 6, 'STU20260003',
 'Nimal', 'Silva',
 '2007-01-10',
 'Male',
 '0774567890',
 'Kalutara',
 '2026-01-12',
 'Active'),

(4, 7, 'STU20260004',
 'Saman', 'Perera',
 '2006-12-05',
 'Male',
 '0755678901',
 'Kandy',
 '2026-01-13',
 'Active'),

(5, 8, 'STU20260005',
 'Kasuni', 'Jayasinghe',
 '2007-05-18',
 'Female',
 '0766789012',
 'Matara',
 '2026-01-14',
 'Active');


-- ============================================================
-- 6. TEACHERS
-- ============================================================

INSERT INTO teachers
    (
        teacher_id,
        user_id,
        employee_number,
        first_name,
        last_name,
        specialization,
        phone,
        email,
        status
    )
VALUES

(1, 2,
 'EMP20260001',
 'Kasun',
 'Perera',
 'Physics',
 '0711111111',
 'kasun@ignite.lk',
 'Active'),

(2, 3,
 'EMP20260002',
 'Nimal',
 'Fernando',
 'Mathematics',
 '0722222222',
 'nimal@ignite.lk',
 'Active');


-- ============================================================
-- 7. CATEGORIES
-- ============================================================

INSERT INTO categories
    (category_id, category_name, description)
VALUES

(1, 'O/L',
 'Ordinary Level subjects and courses'),

(2, 'A/L Science',
 'Advanced Level Science stream courses'),

(3, 'A/L Commerce',
 'Advanced Level Commerce stream courses'),

(4, 'A/L Arts',
 'Advanced Level Arts stream courses'),

(5, 'A/L Technology',
 'Advanced Level Technology stream courses');


-- ============================================================
-- 8. SUBJECTS
-- ============================================================

INSERT INTO subjects
    (subject_id, subject_name, subject_code, description, status)
VALUES

(1, 'Mathematics', 'MATH01',
 'Advanced Level Mathematics',
 TRUE),

(2, 'Physics', 'PHY01',
 'Advanced Level Physics',
 TRUE),

(3, 'Chemistry', 'CHEM01',
 'Advanced Level Chemistry',
 TRUE),

(4, 'Biology', 'BIO01',
 'Advanced Level Biology',
 TRUE),

(5, 'English', 'ENG01',
 'English Language',
 TRUE);


-- ============================================================
-- 9. COURSES
-- ============================================================

INSERT INTO courses
    (
        course_id,
        category_id,
        course_name,
        course_code,
        description,
        duration,
        fee,
        status
    )
VALUES

(1, 2,
 'A/L Science Stream',
 'ALSCI26',
 'Advanced Level Science stream programme',
 '2 Years',
 85000.00,
 'Active'),

(2, 3,
 'A/L Commerce Stream',
 'ALCOM26',
 'Advanced Level Commerce stream programme',
 '2 Years',
 75000.00,
 'Active'),

(3, 1,
 'O/L Mathematics',
 'OLMATH26',
 'Ordinary Level Mathematics programme',
 '1 Year',
 30000.00,
 'Active');


-- ============================================================
-- 10. CLASSROOMS
-- ============================================================

INSERT INTO classrooms
    (
        classroom_id,
        room_name,
        capacity,
        location,
        status
    )
VALUES

(1, 'Room A1', 30, 'Main Building - 1st Floor', 'Available'),
(2, 'Room A2', 25, 'Main Building - 1st Floor', 'Available'),
(3, 'Lab 01', 20, 'Science Building', 'Available');


-- ============================================================
-- 11. CLASSES / BATCHES
-- ============================================================

INSERT INTO classes
    (
        class_id,
        course_id,
        teacher_id,
        classroom_id,
        class_name,
        class_code,
        start_date,
        end_date,
        capacity,
        status
    )
VALUES

(1, 1, 1, 3,
 'A/L Science 2026 - Batch A',
 'ALSCI26A',
 '2026-01-15',
 '2027-12-15',
 20,
 'Active'),

(2, 1, 2, 1,
 'A/L Science 2026 - Batch B',
 'ALSCI26B',
 '2026-01-20',
 '2027-12-20',
 25,
 'Active'),

(3, 3, 2, 2,
 'O/L Mathematics 2026',
 'OLMATH26A',
 '2026-01-10',
 '2026-12-10',
 25,
 'Active');


-- ============================================================
-- 12. ENROLLMENTS
-- ============================================================

INSERT INTO enrollments
    (
        enrollment_id,
        student_id,
        class_id,
        enrollment_date,
        status
    )
VALUES

(1, 1, 1, '2026-01-15', 'Active'),
(2, 2, 1, '2026-01-15', 'Active'),
(3, 3, 1, '2026-01-16', 'Active'),
(4, 4, 2, '2026-01-20', 'Active'),
(5, 5, 2, '2026-01-20', 'Active');


-- ============================================================
-- 13. TIMETABLES
-- ============================================================

INSERT INTO timetables
    (
        timetable_id,
        class_id,
        subject_id,
        teacher_id,
        classroom_id,
        day_of_week,
        start_time,
        end_time,
        status
    )
VALUES

-- Batch A

(1, 1, 2, 1, 3,
 'Monday',
 '08:00:00',
 '10:00:00',
 'Active'),

(2, 1, 3, 1, 3,
 'Wednesday',
 '08:00:00',
 '10:00:00',
 'Active'),

(3, 1, 1, 2, 1,
 'Friday',
 '08:00:00',
 '10:00:00',
 'Active'),

-- Batch B

(4, 2, 2, 1, 3,
 'Tuesday',
 '10:00:00',
 '12:00:00',
 'Active'),

(5, 2, 1, 2, 1,
 'Thursday',
 '10:00:00',
 '12:00:00',
 'Active'),

-- O/L Mathematics

(6, 3, 1, 2, 2,
 'Saturday',
 '08:00:00',
 '10:00:00',
 'Active');


-- ============================================================
-- 14. ATTENDANCE
-- ============================================================

INSERT INTO attendance
    (
        attendance_id,
        student_id,
        timetable_id,
        attendance_date,
        status,
        remarks
    )
VALUES

-- Amal - Student 1

(1, 1, 1, '2026-09-01',
 'Present',
 NULL),

(2, 1, 2, '2026-09-03',
 'Present',
 NULL),

(3, 1, 3, '2026-09-05',
 'Late',
 'Arrived 10 minutes late'),

-- Kamal - Student 2

(4, 2, 1, '2026-09-01',
 'Present',
 NULL),

(5, 2, 2, '2026-09-03',
 'Absent',
 'Sick leave'),

(6, 2, 3, '2026-09-05',
 'Present',
 NULL),

-- Nimal - Student 3

(7, 3, 1, '2026-09-01',
 'Present',
 NULL),

(8, 3, 2, '2026-09-03',
 'Present',
 NULL),

(9, 3, 3, '2026-09-05',
 'Present',
 NULL),

-- Saman - Student 4

(10, 4, 4, '2026-09-02',
 'Present',
 NULL),

(11, 4, 5, '2026-09-04',
 'Late',
 'Traffic delay'),

-- Kasuni - Student 5

(12, 5, 4, '2026-09-02',
 'Present',
 NULL),

(13, 5, 5, '2026-09-04',
 'Present',
 NULL);


-- ============================================================
-- 15. LESSONS
-- ============================================================

INSERT INTO lessons
    (
        lesson_id,
        class_id,
        teacher_id,
        lesson_title,
        description,
        lesson_date,
        status
    )
VALUES

(1, 1, 1,
 'Introduction to Mechanics',
 'Introduction to basic mechanics and motion',
 '2026-09-01',
 'Completed'),

(2, 1, 1,
 'Forces and Motion',
 'Study of Newtons laws of motion',
 '2026-09-03',
 'Completed'),

(3, 1, 2,
 'Differentiation',
 'Introduction to differentiation',
 '2026-09-05',
 'Completed');


-- ============================================================
-- 16. LEARNING MATERIALS
-- ============================================================

INSERT INTO learning_materials
    (
        material_id,
        lesson_id,
        uploaded_by,
        title,
        material_type,
        file_path,
        status
    )
VALUES

(1, 1, 2,
 'Mechanics Introduction',
 'PDF',
 'uploads/materials/mechanics-introduction.pdf',
 'Active'),

(2, 2, 2,
 'Newton Laws Notes',
 'PDF',
 'uploads/materials/newton-laws.pdf',
 'Active'),

(3, 3, 3,
 'Differentiation Notes',
 'PDF',
 'uploads/materials/differentiation.pdf',
 'Active');


-- ============================================================
-- 17. ASSIGNMENTS
-- ============================================================

INSERT INTO assignments
    (
        assignment_id,
        class_id,
        teacher_id,
        title,
        description,
        issue_date,
        due_date,
        max_marks,
        status
    )
VALUES

(1, 1, 1,
 'Mechanics Assignment 01',
 'Answer questions related to basic mechanics',
 '2026-09-01',
 '2026-09-10',
 50,
 'Published'),

(2, 1, 2,
 'Mathematics Assignment 01',
 'Complete the differentiation exercises',
 '2026-09-05',
 '2026-09-15',
 50,
 'Published');


-- ============================================================
-- 18. SUBMISSIONS
-- ============================================================

INSERT INTO submissions
    (
        submission_id,
        assignment_id,
        student_id,
        file_path,
        submitted_at,
        marks,
        status
    )
VALUES

(1, 1, 1,
 'uploads/assignments/student1_mechanics.pdf',
 '2026-09-08 10:30:00',
 42,
 'Graded'),

(2, 1, 2,
 'uploads/assignments/student2_mechanics.pdf',
 '2026-09-09 09:20:00',
 NULL,
 'Submitted'),

(3, 2, 3,
 'uploads/assignments/student3_math.pdf',
 '2026-09-09 11:00:00',
 45,
 'Graded');


-- ============================================================
-- 19. PROGRESS
-- ============================================================

INSERT INTO progress
    (
        progress_id,
        student_id,
        class_id,
        completion_percentage,
        average_marks
    )
VALUES

(1, 1, 1, 85.00, 84.00),
(2, 2, 1, 70.00, 76.00),
(3, 3, 1, 92.00, 88.00),
(4, 4, 2, 78.00, 80.00),
(5, 5, 2, 90.00, 91.00);


-- ============================================================
-- 20. ASSIGNMENT FEEDBACK
-- ============================================================

INSERT INTO assignment_feedback
    (
        feedback_id,
        submission_id,
        teacher_id,
        feedback_text
    )
VALUES

(1, 1, 1,
 'Good work. Improve the explanation of the final calculation.'),

(2, 3, 2,
 'Excellent work. Most answers are clearly explained.');


-- ============================================================
-- 21. FEE PACKAGES
-- ============================================================

INSERT INTO fee_packages
    (
        package_id,
        class_id,
        package_name,
        amount,
        description,
        status
    )
VALUES

(1, 1,
 'Monthly Fee - Science Batch A',
 8500.00,
 'Monthly tuition fee',
 'Active'),

(2, 2,
 'Monthly Fee - Science Batch B',
 8500.00,
 'Monthly tuition fee',
 'Active'),

(3, 3,
 'Monthly Fee - O/L Mathematics',
 3000.00,
 'Monthly tuition fee',
 'Active');


-- ============================================================
-- 22. PAYMENTS
-- ============================================================

INSERT INTO payments
    (
        payment_id,
        student_id,
        package_id,
        amount,
        payment_date,
        payment_method,
        transaction_reference,
        status
    )
VALUES

(1, 1, 1,
 8500.00,
 '2026-09-01',
 'Bank Transfer',
 'TXN100001',
 'Completed'),

(2, 2, 1,
 8500.00,
 '2026-09-02',
 'Cash',
 'TXN100002',
 'Completed'),

(3, 3, 1,
 8500.00,
 '2026-09-02',
 'Card',
 'TXN100003',
 'Completed'),

(4, 4, 2,
 8500.00,
 '2026-09-03',
 'Bank Transfer',
 'TXN100004',
 'Completed');


-- ============================================================
-- 23. INVOICES
-- ============================================================

INSERT INTO invoices
    (
        invoice_id,
        student_id,
        payment_id,
        invoice_number,
        issue_date,
        total_amount,
        status
    )
VALUES

(1, 1, 1,
 'INV20260001',
 '2026-09-01',
 8500.00,
 'Paid'),

(2, 2, 2,
 'INV20260002',
 '2026-09-02',
 8500.00,
 'Paid'),

(3, 3, 3,
 'INV20260003',
 '2026-09-02',
 8500.00,
 'Paid'),

(4, 4, 4,
 'INV20260004',
 '2026-09-03',
 8500.00,
 'Paid');


-- ============================================================
-- 24. STUDENT FEEDBACK
-- ============================================================

INSERT INTO feedback
    (
        feedback_id,
        student_id,
        class_id,
        rating,
        feedback_text,
        status
    )
VALUES

(1, 1, 1,
 5,
 'The classes are very informative and well organized.',
 'Reviewed'),

(2, 2, 1,
 4,
 'Good teaching environment.',
 'Reviewed'),

(3, 3, 1,
 5,
 'Teachers explain difficult topics clearly.',
 'Pending');


-- ============================================================
-- 25. COMPLAINTS
-- ============================================================

INSERT INTO complaints
    (
        complaint_id,
        student_id,
        category,
        subject,
        description,
        response,
        responded_by,
        responded_at,
        status
    )
VALUES

(1, 2,
 'Timetable',
 'Request for timetable change',
 'I would like to request a timetable adjustment.',
 'Your request is currently being reviewed.',
 1,
 '2026-09-06 10:00:00',
 'Under Review'),

(2, 5,
 'Classroom',
 'Classroom equipment issue',
 'The projector in the classroom is not working properly.',
 NULL,
 NULL,
 NULL,
 'Pending');


-- ============================================================
-- 26. ANNOUNCEMENTS
-- ============================================================

INSERT INTO announcements
    (
        announcement_id,
        created_by,
        title,
        content,
        target_role,
        publish_date,
        expiry_date,
        status
    )
VALUES

(1, 1,
 'September Monthly Test',
 'The monthly test will be held during the third week of September.',
 3,
 '2026-09-01 08:00:00',
 '2026-09-20 23:59:59',
 'Published'),

(2, 1,
 'Staff Meeting',
 'All teachers are requested to attend the monthly staff meeting.',
 2,
 '2026-09-02 08:00:00',
 '2026-09-15 23:59:59',
 'Published');


-- ============================================================
-- 27. NOTIFICATIONS
-- ============================================================

INSERT INTO notifications
    (
        notification_id,
        user_id,
        title,
        message,
        notification_type,
        is_read
    )
VALUES

(1, 4,
 'New Assignment',
 'A new Mechanics assignment has been published.',
 'Assignment',
 FALSE),

(2, 5,
 'Payment Successful',
 'Your monthly payment has been successfully recorded.',
 'Payment',
 TRUE),

(3, 6,
 'New Announcement',
 'A new announcement has been published.',
 'Announcement',
 FALSE),

(4, 7,
 'Attendance Reminder',
 'Please check your attendance record.',
 'Attendance',
 FALSE);


-- ============================================================
-- 28. ACTIVITY LOGS
-- ============================================================

INSERT INTO activity_logs
    (
        log_id,
        user_id,
        action,
        table_name,
        record_id,
        description,
        ip_address
    )
VALUES

(1, 1,
 'LOGIN',
 'users',
 1,
 'Administrator logged into the system',
 '127.0.0.1'),

(2, 1,
 'CREATE',
 'students',
 1,
 'Student record created',
 '127.0.0.1'),

(3, 2,
 'CREATE',
 'attendance',
 1,
 'Attendance recorded for student',
 '127.0.0.1'),

(4, 2,
 'UPDATE',
 'attendance',
 3,
 'Attendance status updated',
 '127.0.0.1');
