-- Fictional Demo Campus records for local use and portfolio screenshots.

INSERT INTO departments (department_id, department_name) VALUES
    (1, 'Computing and Design'),
    (2, 'Business and Management'),
    (3, 'Arts and Communication');

INSERT INTO programs (program_id, program_name) VALUES
    (1, 'BS Information Systems'),
    (2, 'BS Business Administration'),
    (3, 'BA Communication');

INSERT INTO users (user_id, username, password, full_name, email, role, about_me) VALUES
    (1, 'demo.admin', @demo_hash, 'Alex Reyes', 'admin@demo-campus.test', 'admin', 'Demo Campus registrar and portal administrator.'),
    (2, 'demo.faculty', @demo_hash, 'Mina Navarro', 'faculty@demo-campus.test', 'teacher', 'I teach information systems and web development.'),
    (3, 'demo.student', @demo_hash, 'Kai Santos', 'student@demo-campus.test', 'student', 'Information systems student interested in accessible design.'),
    (4, 'demo.sam', @demo_hash, 'Sam Flores', 'sam@demo-campus.test', 'student', NULL),
    (5, 'demo.robin', @demo_hash, 'Robin Lim', 'robin@demo-campus.test', 'student', NULL),
    (6, 'demo.jules', @demo_hash, 'Jules Rivera', 'jules@demo-campus.test', 'teacher', NULL),
    (7, 'demo.jamie', @demo_hash, 'Jamie Velasco', 'jamie@demo-campus.test', 'student', NULL);

INSERT INTO teacher_info (user_id, teacher_id, department_id) VALUES
    (2, 'DC-F-010', 1),
    (6, 'DC-F-011', 3);

INSERT INTO student_info (user_id, student_id, program, year_level) VALUES
    (3, 'DC-S-1001', 'BS Information Systems', 2),
    (4, 'DC-S-1002', 'BS Information Systems', 2),
    (5, 'DC-S-1003', 'BA Communication', 2),
    (7, 'DC-S-1004', 'BS Business Administration', 1);

INSERT INTO courses (course_id, course_code, course_name, units, teacher_id, semester, schedule_day, schedule_time, description) VALUES
    (1, 'IS 204', 'Web Application Development', 3, 2, 'First Semester', 'Monday', '09:00 AM - 10:30 AM', 'Build web applications with server-side validation and a relational database.'),
    (2, 'IS 206', 'Database Design', 3, 2, 'First Semester', 'Wednesday', '10:30 AM - 12:00 PM', 'Model data and write queries for real application workflows.'),
    (3, 'COM 102', 'Digital Communication', 3, 6, 'First Semester', 'Thursday', '01:00 PM - 02:30 PM', 'Plan and evaluate communication for digital channels.'),
    (4, 'IS 201', 'Foundations of Information Systems', 3, 2, 'First Semester', 'Friday', '09:00 AM - 10:30 AM', 'Explore how people, data, and software support organizations.');

INSERT INTO enrollments (student_id, course_id) VALUES
    (3, 1), (3, 2), (3, 3), (4, 1), (4, 2), (5, 3), (7, 4);

INSERT INTO grades (student_id, course_id, grade, encoded_by) VALUES
    (3, 1, 1.25, 2), (3, 2, 1.50, 2), (3, 3, 1.75, 6),
    (4, 1, 1.50, 2), (4, 2, 1.75, 2), (5, 3, 1.25, 6);

INSERT INTO announcements (title, content, author_id, audience, course_id, date_posted) VALUES
    ('Welcome to Demo Campus', 'Check your course schedules in the portal. The registrar can help with enrollment questions during the first week.', 1, 'all', NULL, '2026-09-10 08:00:00'),
    ('Web lab schedule', 'Bring your project outline to the next lab. We will review the routes, data model, and validation rules in class.', 2, 'class', 1, '2026-09-11 10:30:00'),
    ('Database practice exercises', 'Work through the join exercises before Wednesday. Bring one query you would like to discuss.', 2, 'class', 2, '2026-09-12 09:15:00'),
    ('Student advising hours', 'Academic advisors are available on Friday from 2:00 to 4:00 PM at the student services desk.', 1, 'students', NULL, '2026-09-13 14:00:00');

INSERT INTO activity_logs (user_id, action, details, ip_address, role, status, `timestamp`) VALUES
    (1, 'Course Created', 'Added Web Application Development to the demo catalog.', '192.0.2.10', 'admin', 'success', '2026-09-10 09:00:00'),
    (1, 'Student Enrolled', 'Enrolled Kai Santos in Database Design.', '192.0.2.10', 'admin', 'success', '2026-09-10 09:15:00'),
    (2, 'Grade Updated', 'Published a grade for Web Application Development.', '192.0.2.20', 'teacher', 'success', '2026-09-12 11:00:00');
