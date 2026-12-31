USE campusone;
-- First-run administrator. Sign in once and replace this temporary password.
INSERT INTO users(full_name,username,email,password_hash,role,status)
VALUES ('CampusOne Administrator','admin','admin@campusone.local','$2y$12$D/b.SzvwZMh3hmrd6riRveUU2ocrKrf6l0ZmdxLTtrYDhlrLAgWt6','admin','active')
ON DUPLICATE KEY UPDATE username=username;
-- Optional demonstration records. All are editable from the application.
INSERT INTO module_records(module_key,data) VALUES
('departments',JSON_OBJECT('name','Computer Science & Engineering','code','CSE','head','Dr. Meera Shah','email','cse@campus.edu','status','Active')),
('departments',JSON_OBJECT('name','Business Administration','code','BBA','head','Prof. Arjun Rao','email','bba@campus.edu','status','Active')),
('students',JSON_OBJECT('name','Aarav Mehta','student_no','CO-2026-001','email','aarav.student@example.com','phone','9876501001','department','Computer Science & Engineering','course','B.Tech CSE','year','2','status','Active')),
('students',JSON_OBJECT('name','Ananya Kulkarni','student_no','CO-2026-002','email','ananya.student@example.com','phone','9876501002','department','Business Administration','course','BBA','year','1','status','Active')),
('guardians',JSON_OBJECT('name','Rohan Mehta','relationship','Father','email','rohan.parent@example.com','phone','9876502001','student_id','CO-2026-001','address','Panvel, Maharashtra')),
('courses',JSON_OBJECT('name','B.Tech Computer Science','code','BT-CS','department','Computer Science & Engineering','duration','4 years','capacity','120','status','Active')),
('courses',JSON_OBJECT('name','Bachelor of Business Administration','code','BBA','department','Business Administration','duration','3 years','capacity','90','status','Active')),
('teachers',JSON_OBJECT('name','Dr. Meera Shah','employee_id','FAC-001','email','meera.shah@campus.edu','phone','9876503001','department','Computer Science & Engineering','designation','Associate Professor')),
('subjects',JSON_OBJECT('name','Database Management Systems','code','CS-302','course','B.Tech Computer Science','teacher','Dr. Meera Shah','semester','3','credits','4')),
('enrollments',JSON_OBJECT('student','CO-2026-001','course','B.Tech Computer Science','academic_year','2026-27','semester','3','enrolled_on','2026-07-01','status','Active')),
('attendance',JSON_OBJECT('student','CO-2026-001','subject','Database Management Systems','date','2026-12-10','period','2','status','Present','remarks','On time')),
('exams',JSON_OBJECT('name','End Semester Assessment','course','B.Tech Computer Science','subject','Database Management Systems','exam_date','2026-12-20','max_marks','100','venue','Block A · Room 204')),
('results',JSON_OBJECT('student','CO-2026-001','exam','Mid Semester Assessment','subject','Database Management Systems','marks','86','grade','A','remarks','Good performance')),
('fees',JSON_OBJECT('student','CO-2026-001','fee_type','Semester tuition','amount','45000','due_date','2026-12-31','status','Pending','academic_year','2026-27')),
('payments',JSON_OBJECT('student','CO-2026-001','receipt_no','RCPT-26001','amount','25000','payment_date','2026-11-15','method','UPI','status','Completed')),
('classrooms',JSON_OBJECT('name','Innovation Lab 2','building','Academic Block A','capacity','42','room_type','Computer Lab','status','Available')),
('timetables',JSON_OBJECT('course','B.Tech Computer Science','subject','Database Management Systems','teacher','Dr. Meera Shah','day','Monday','start_time','10:00','end_time','11:00','room','A-204')),
('assignments',JSON_OBJECT('title','Relational Database Design','course','B.Tech Computer Science','subject','Database Management Systems','assigned_by','Dr. Meera Shah','due_date','2026-12-22','status','Open')),
('activities',JSON_OBJECT('name','Campus Innovation Showcase','category','Technology','coordinator','Student Council','event_date','2027-01-18','venue','Main Auditorium','status','Upcoming'));
