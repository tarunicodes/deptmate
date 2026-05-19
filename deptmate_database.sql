-- ============================================================
--  DeptMate – BCA Department Portal
--  Database: deptmate_db
--  College: CTTE WC (Coimbatore)
--  Run this file in phpMyAdmin or MySQL command line
-- ============================================================

CREATE DATABASE IF NOT EXISTS deptmate_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE deptmate_db;

-- ============================================================
--  TABLE: users (stores all users with roles)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_code   VARCHAR(10) NOT NULL UNIQUE,
  name        VARCHAR(100) NOT NULL,
  email       VARCHAR(100) NOT NULL UNIQUE,
  password    VARCHAR(255) NOT NULL COMMENT 'Store as MD5 or bcrypt in production',
  role        ENUM('admin','faculty','student') NOT NULL DEFAULT 'student',
  is_active   TINYINT(1) DEFAULT 1,
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
--  TABLE: students
-- ============================================================
CREATE TABLE IF NOT EXISTS students (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  roll_no     VARCHAR(20) NOT NULL UNIQUE,
  email       VARCHAR(100) NOT NULL UNIQUE,
  name        VARCHAR(100) NOT NULL,
  dob         DATE NOT NULL,
  batch       VARCHAR(20) DEFAULT '2023-2026',
  section     CHAR(1) DEFAULT 'A',
  phone       VARCHAR(15),
  address     TEXT,
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
--  TABLE: faculty
-- ============================================================
CREATE TABLE IF NOT EXISTS faculty (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  staff_id    VARCHAR(20) NOT NULL UNIQUE,
  email       VARCHAR(100) NOT NULL UNIQUE,
  name        VARCHAR(100) NOT NULL,
  designation VARCHAR(60),
  subjects    VARCHAR(255),
  dob         DATE,
  phone       VARCHAR(15),
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
--  TABLE: subjects
-- ============================================================
CREATE TABLE IF NOT EXISTS subjects (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  code        VARCHAR(20) NOT NULL UNIQUE,
  name        VARCHAR(100) NOT NULL,
  semester    INT DEFAULT 1,
  credits     INT DEFAULT 3,
  faculty_id  INT,
  FOREIGN KEY (faculty_id) REFERENCES faculty(id)
);

-- ============================================================
--  TABLE: attendance
-- ============================================================
CREATE TABLE IF NOT EXISTS attendance (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  student_id  INT NOT NULL,
  subject_id  INT NOT NULL,
  date        DATE NOT NULL,
  hour        INT DEFAULT 1 COMMENT '1-6 class hour',
  status      ENUM('Present','Absent','Late') NOT NULL DEFAULT 'Absent',
  marked_by   INT COMMENT 'faculty user_id',
  marked_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_att (student_id, subject_id, date, hour),
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  FOREIGN KEY (subject_id) REFERENCES subjects(id)
);

-- ============================================================
--  TABLE: fee_structure
-- ============================================================
CREATE TABLE IF NOT EXISTS fee_structure (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  semester    VARCHAR(50) NOT NULL,
  tuition_fee DECIMAL(10,2) NOT NULL DEFAULT 0,
  lab_fee     DECIMAL(10,2) NOT NULL DEFAULT 0,
  exam_fee    DECIMAL(10,2) NOT NULL DEFAULT 0,
  other_fee   DECIMAL(10,2) NOT NULL DEFAULT 0,
  fine_amount DECIMAL(10,2) NOT NULL DEFAULT 500,
  start_date  DATE NOT NULL,
  deadline    DATE NOT NULL,
  academic_year VARCHAR(20) DEFAULT '2025-26'
);

-- ============================================================
--  TABLE: student_fees
-- ============================================================
CREATE TABLE IF NOT EXISTS student_fees (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  student_id  INT NOT NULL,
  fee_id      INT NOT NULL,
  paid        TINYINT(1) DEFAULT 0,
  paid_date   DATE,
  fine_added  DECIMAL(10,2) DEFAULT 0,
  payment_ref VARCHAR(50),
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  FOREIGN KEY (fee_id) REFERENCES fee_structure(id)
);

-- ============================================================
--  TABLE: notices
-- ============================================================
CREATE TABLE IF NOT EXISTS notices (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(200) NOT NULL,
  content     TEXT NOT NULL,
  type        ENUM('General','Exam','Fee','Event','Holiday','Urgent') DEFAULT 'General',
  is_important TINYINT(1) DEFAULT 0,
  posted_by   INT NOT NULL COMMENT 'faculty user_id',
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (posted_by) REFERENCES users(id)
);

-- ============================================================
--  TABLE: study_materials
-- ============================================================
CREATE TABLE IF NOT EXISTS study_materials (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(200) NOT NULL,
  subject_id  INT NOT NULL,
  topic       VARCHAR(200),
  description TEXT,
  file_name   VARCHAR(255),
  file_type   VARCHAR(20) DEFAULT 'pdf',
  file_path   VARCHAR(500),
  uploaded_by INT NOT NULL COMMENT 'faculty user_id',
  uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (subject_id) REFERENCES subjects(id),
  FOREIGN KEY (uploaded_by) REFERENCES users(id)
);

-- ============================================================
--  TABLE: college_mail
-- ============================================================
CREATE TABLE IF NOT EXISTS college_mail (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  from_email  VARCHAR(100) NOT NULL,
  subject     VARCHAR(200) NOT NULL,
  body        TEXT NOT NULL,
  category    VARCHAR(50) DEFAULT 'General',
  sent_at     DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
--  SEED: USERS (faculty)
-- ============================================================
INSERT INTO users (user_code, name, email, password, role) VALUES
('F001','Priya Muthukumar','priya.m@cttewc.edu.in','15091980','faculty'),
('F002','Ravi Kumar','ravi.k@cttewc.edu.in','22031975','faculty'),
('F003','Kavitha Sundar','kavitha.s@cttewc.edu.in','10071985','faculty'),
('F004','Murugan Pandian','murugan.p@cttewc.edu.in','05051982','faculty'),
('F005','Selvi Rajendran','selvi.r@cttewc.edu.in','18121988','faculty');

-- ============================================================
--  SEED: FACULTY RECORDS
-- ============================================================
INSERT INTO faculty (user_id, staff_id, email, name, designation, subjects, dob) VALUES
(1,'FAC001','priya.m@cttewc.edu.in','Priya Muthukumar','HOD','Python Programming, Data Structures','1980-09-15'),
(2,'FAC002','ravi.k@cttewc.edu.in','Ravi Kumar','Assistant Professor','DBMS, Computer Networks','1975-03-22'),
(3,'FAC003','kavitha.s@cttewc.edu.in','Kavitha Sundar','Associate Professor','Web Technology, Software Engineering','1985-07-10'),
(4,'FAC004','murugan.p@cttewc.edu.in','Murugan Pandian','Assistant Professor','Operating Systems, Computer Networks','1982-05-05'),
(5,'FAC005','selvi.r@cttewc.edu.in','Selvi Rajendran','Lab Instructor','Python Programming, Web Technology','1988-12-18');

-- ============================================================
--  SEED: USERS (50 Students)
--  Password = DOB as DDMMYYYY
-- ============================================================
INSERT INTO users (user_code, name, email, password, role) VALUES
('S01','Arun Kumar M','23bca01@cttewc.edu.in','01012005','student'),
('S02','Priya Devi S','23bca02@cttewc.edu.in','15032004','student'),
('S03','Karthik R','23bca03@cttewc.edu.in','22072005','student'),
('S04','Divya Bharathi K','23bca04@cttewc.edu.in','10112004','student'),
('S05','Manikandan S','23bca05@cttewc.edu.in','03052005','student'),
('S06','Lakshmi Priya N','23bca06@cttewc.edu.in','17092004','student'),
('S07','Vijay Anand T','23bca07@cttewc.edu.in','28022005','student'),
('S08','Sangeetha M','23bca08@cttewc.edu.in','12082004','student'),
('S09','Deepan P','23bca09@cttewc.edu.in','06042005','student'),
('S10','Nithya R','23bca10@cttewc.edu.in','25122004','student'),
('S11','Hariharan K','23bca11@cttewc.edu.in','14062005','student'),
('S12','Anitha Devi L','23bca12@cttewc.edu.in','30092004','student'),
('S13','Surya S','23bca13@cttewc.edu.in','07012005','student'),
('S14','Meena K','23bca14@cttewc.edu.in','19052004','student'),
('S15','Prashanth D','23bca15@cttewc.edu.in','11032005','student'),
('S16','Kavya P','23bca16@cttewc.edu.in','24112004','student'),
('S17','Balaji R','23bca17@cttewc.edu.in','02082005','student'),
('S18','Sowmiya N','23bca18@cttewc.edu.in','13102004','student'),
('S19','Murugesan A','23bca19@cttewc.edu.in','20042005','student'),
('S20','Janani S','23bca20@cttewc.edu.in','08072004','student'),
('S21','Vignesh K','23bca21@cttewc.edu.in','16022005','student'),
('S22','Tamilarasi M','23bca22@cttewc.edu.in','27062004','student'),
('S23','Praveen Kumar R','23bca23@cttewc.edu.in','09092005','student'),
('S24','Keerthana V','23bca24@cttewc.edu.in','01012004','student'),
('S25','Dinesh G','23bca25@cttewc.edu.in','18052005','student'),
('S26','Padmavathi K','23bca26@cttewc.edu.in','29032004','student'),
('S27','Sathish B','23bca27@cttewc.edu.in','14112005','student'),
('S28','Renuka S','23bca28@cttewc.edu.in','05072004','student'),
('S29','Lokesh P','23bca29@cttewc.edu.in','22012005','student'),
('S30','Nandhini T','23bca30@cttewc.edu.in','11082004','student'),
('S31','Aravind Kumar S','23bca31@cttewc.edu.in','03122005','student'),
('S32','Mythili R','23bca32@cttewc.edu.in','26042004','student'),
('S33','Rajesh M','23bca33@cttewc.edu.in','15092005','student'),
('S34','Umayal V','23bca34@cttewc.edu.in','07022004','student'),
('S35','Gokul S','23bca35@cttewc.edu.in','20102005','student'),
('S36','Bharathi M','23bca36@cttewc.edu.in','12062004','student'),
('S37','Senthilkumar R','23bca37@cttewc.edu.in','28112005','student'),
('S38','Vijayalakshmi P','23bca38@cttewc.edu.in','01032004','student'),
('S39','Mohan Kumar T','23bca39@cttewc.edu.in','19072005','student'),
('S40','Pooja S','23bca40@cttewc.edu.in','06092004','student'),
('S41','Tamil Selvan K','23bca41@cttewc.edu.in','23012005','student'),
('S42','Ramya Devi N','23bca42@cttewc.edu.in','14042004','student'),
('S43','Suresh P','23bca43@cttewc.edu.in','30082005','student'),
('S44','Geetha L','23bca44@cttewc.edu.in','17122004','student'),
('S45','Arjun Raj M','23bca45@cttewc.edu.in','08022005','student'),
('S46','Priyadharshini K','23bca46@cttewc.edu.in','25052004','student'),
('S47','Ganesh Kumar R','23bca47@cttewc.edu.in','10102005','student'),
('S48','Aishwarya S','23bca48@cttewc.edu.in','02062004','student'),
('S49','Kiran Raj T','23bca49@cttewc.edu.in','16112005','student'),
('S50','Thenmozhi P','23bca50@cttewc.edu.in','29072004','student');

-- ============================================================
--  SEED: STUDENTS TABLE
-- ============================================================
INSERT INTO students (user_id, roll_no, email, name, dob, batch, section, phone, address) VALUES
(6, '23BCA01','23bca01@cttewc.edu.in','Arun Kumar M','2005-01-01','2023-2026','A','9876501001','12, Gandhi Street, Coimbatore'),
(7, '23BCA02','23bca02@cttewc.edu.in','Priya Devi S','2004-03-15','2023-2026','A','9876501002','34, Anna Nagar, Tiruppur'),
(8, '23BCA03','23bca03@cttewc.edu.in','Karthik R','2005-07-22','2023-2026','A','9876501003','5, Nehru Street, Erode'),
(9, '23BCA04','23bca04@cttewc.edu.in','Divya Bharathi K','2004-11-10','2023-2026','A','9876501004','78, Perur Road, Coimbatore'),
(10,'23BCA05','23bca05@cttewc.edu.in','Manikandan S','2005-05-03','2023-2026','A','9876501005','23, Kaveri Nagar, Salem'),
(11,'23BCA06','23bca06@cttewc.edu.in','Lakshmi Priya N','2004-09-17','2023-2026','A','9876501006','9, Sai Baba Colony, Coimbatore'),
(12,'23BCA07','23bca07@cttewc.edu.in','Vijay Anand T','2005-02-28','2023-2026','A','9876501007','45, KK Nagar, Chennai'),
(13,'23BCA08','23bca08@cttewc.edu.in','Sangeetha M','2004-08-12','2023-2026','A','9876501008','67, Gandhi Park Road, Coimbatore'),
(14,'23BCA09','23bca09@cttewc.edu.in','Deepan P','2005-04-06','2023-2026','A','9876501009','11, Bharathi Nagar, Tiruppur'),
(15,'23BCA10','23bca10@cttewc.edu.in','Nithya R','2004-12-25','2023-2026','A','9876501010','88, Saibaba Colony, Coimbatore'),
(16,'23BCA11','23bca11@cttewc.edu.in','Hariharan K','2005-06-14','2023-2026','B','9876501011','3, Ramnagar, Coimbatore'),
(17,'23BCA12','23bca12@cttewc.edu.in','Anitha Devi L','2004-09-30','2023-2026','B','9876501012','56, Thudiyalur Road, Coimbatore'),
(18,'23BCA13','23bca13@cttewc.edu.in','Surya S','2005-01-07','2023-2026','B','9876501013','22, Ganapathy, Coimbatore'),
(19,'23BCA14','23bca14@cttewc.edu.in','Meena K','2004-05-19','2023-2026','B','9876501014','14, Vinayagar Nagar, Tiruppur'),
(20,'23BCA15','23bca15@cttewc.edu.in','Prashanth D','2005-03-11','2023-2026','B','9876501015','37, Sundarapuram, Coimbatore'),
(21,'23BCA16','23bca16@cttewc.edu.in','Kavya P','2004-11-24','2023-2026','B','9876501016','61, Pappanaickenpalayam, Coimbatore'),
(22,'23BCA17','23bca17@cttewc.edu.in','Balaji R','2005-08-02','2023-2026','B','9876501017','5, Ondipudur, Coimbatore'),
(23,'23BCA18','23bca18@cttewc.edu.in','Sowmiya N','2004-10-13','2023-2026','B','9876501018','29, Vadavalli, Coimbatore'),
(24,'23BCA19','23bca19@cttewc.edu.in','Murugesan A','2005-04-20','2023-2026','B','9876501019','44, Kovaipudur, Coimbatore'),
(25,'23BCA20','23bca20@cttewc.edu.in','Janani S','2004-07-08','2023-2026','B','9876501020','71, Peelamedu, Coimbatore'),
(26,'23BCA21','23bca21@cttewc.edu.in','Vignesh K','2005-02-16','2023-2026','A','9876501021','8, Ramanathapuram, Coimbatore'),
(27,'23BCA22','23bca22@cttewc.edu.in','Tamilarasi M','2004-06-27','2023-2026','A','9876501022','35, Singanallur, Coimbatore'),
(28,'23BCA23','23bca23@cttewc.edu.in','Praveen Kumar R','2005-09-09','2023-2026','A','9876501023','53, Hopes College Road, Coimbatore'),
(29,'23BCA24','23bca24@cttewc.edu.in','Keerthana V','2004-01-01','2023-2026','A','9876501024','17, Goldwins, Coimbatore'),
(30,'23BCA25','23bca25@cttewc.edu.in','Dinesh G','2005-05-18','2023-2026','A','9876501025','42, RS Puram, Coimbatore'),
(31,'23BCA26','23bca26@cttewc.edu.in','Padmavathi K','2004-03-29','2023-2026','A','9876501026','6, Tatabad, Coimbatore'),
(32,'23BCA27','23bca27@cttewc.edu.in','Sathish B','2005-11-14','2023-2026','A','9876501027','58, Gandhipuram, Coimbatore'),
(33,'23BCA28','23bca28@cttewc.edu.in','Renuka S','2004-07-05','2023-2026','A','9876501028','31, Puliakulam, Coimbatore'),
(34,'23BCA29','23bca29@cttewc.edu.in','Lokesh P','2005-01-22','2023-2026','A','9876501029','74, Ukkadam, Coimbatore'),
(35,'23BCA30','23bca30@cttewc.edu.in','Nandhini T','2004-08-11','2023-2026','A','9876501030','19, Podanur, Coimbatore'),
(36,'23BCA31','23bca31@cttewc.edu.in','Aravind Kumar S','2005-12-03','2023-2026','B','9876501031','50, Saravanampatti, Coimbatore'),
(37,'23BCA32','23bca32@cttewc.edu.in','Mythili R','2004-04-26','2023-2026','B','9876501032','13, Kalapatti, Coimbatore'),
(38,'23BCA33','23bca33@cttewc.edu.in','Rajesh M','2005-09-15','2023-2026','B','9876501033','66, Vilankurichi, Coimbatore'),
(39,'23BCA34','23bca34@cttewc.edu.in','Umayal V','2004-02-07','2023-2026','B','9876501034','27, Nanjundapuram, Coimbatore'),
(40,'23BCA35','23bca35@cttewc.edu.in','Gokul S','2005-10-20','2023-2026','B','9876501035','4, Kurichi, Coimbatore'),
(41,'23BCA36','23bca36@cttewc.edu.in','Bharathi M','2004-06-12','2023-2026','B','9876501036','82, Vettaikaranpudur, Coimbatore'),
(42,'23BCA37','23bca37@cttewc.edu.in','Senthilkumar R','2005-11-28','2023-2026','B','9876501037','16, Thondamuthur, Coimbatore'),
(43,'23BCA38','23bca38@cttewc.edu.in','Vijayalakshmi P','2004-03-01','2023-2026','B','9876501038','39, Chettipalayam, Coimbatore'),
(44,'23BCA39','23bca39@cttewc.edu.in','Mohan Kumar T','2005-07-19','2023-2026','B','9876501039','63, Madukkarai, Coimbatore'),
(45,'23BCA40','23bca40@cttewc.edu.in','Pooja S','2004-09-06','2023-2026','B','9876501040','28, Sulur, Coimbatore'),
(46,'23BCA41','23bca41@cttewc.edu.in','Tamil Selvan K','2005-01-23','2023-2026','A','9876501041','55, Kinathukadavu, Coimbatore'),
(47,'23BCA42','23bca42@cttewc.edu.in','Ramya Devi N','2004-04-14','2023-2026','A','9876501042','7, Pollachi Road, Coimbatore'),
(48,'23BCA43','23bca43@cttewc.edu.in','Suresh P','2005-08-30','2023-2026','A','9876501043','47, Anaimalai, Coimbatore'),
(49,'23BCA44','23bca44@cttewc.edu.in','Geetha L','2004-12-17','2023-2026','A','9876501044','21, Kinathukadavu, Coimbatore'),
(50,'23BCA45','23bca45@cttewc.edu.in','Arjun Raj M','2005-02-08','2023-2026','A','9876501045','76, Ettimadai, Coimbatore'),
(51,'23BCA46','23bca46@cttewc.edu.in','Priyadharshini K','2004-05-25','2023-2026','A','9876501046','32, Perur, Coimbatore'),
(52,'23BCA47','23bca47@cttewc.edu.in','Ganesh Kumar R','2005-10-10','2023-2026','B','9876501047','18, Annur, Coimbatore'),
(53,'23BCA48','23bca48@cttewc.edu.in','Aishwarya S','2004-06-02','2023-2026','B','9876501048','59, Mettupalayam, Coimbatore'),
(54,'23BCA49','23bca49@cttewc.edu.in','Kiran Raj T','2005-11-16','2023-2026','B','9876501049','43, Coonoor Road, Nilgiris'),
(55,'23BCA50','23bca50@cttewc.edu.in','Thenmozhi P','2004-07-29','2023-2026','B','9876501050','87, Ooty Road, Coimbatore');

-- ============================================================
--  SEED: SUBJECTS
-- ============================================================
INSERT INTO subjects (code, name, semester, credits, faculty_id) VALUES
('BCA301','Python Programming',3,4,1),
('BCA302','Data Structures',3,4,1),
('BCA303','Database Management System',3,4,2),
('BCA304','Computer Networks',3,3,2),
('BCA305','Web Technology',3,3,3),
('BCA306','Operating Systems',3,3,4),
('BCA307','Software Engineering',3,3,3);

-- ============================================================
--  SEED: FEE STRUCTURE
-- ============================================================
INSERT INTO fee_structure (semester, tuition_fee, lab_fee, exam_fee, other_fee, fine_amount, start_date, deadline, academic_year) VALUES
('Semester II (2025-26)', 12000.00, 3000.00, 800.00, 500.00, 500.00, '2025-12-01', '2026-03-31', '2025-26');

-- ============================================================
--  SEED: STUDENT FEES (50 students)
-- ============================================================
INSERT INTO student_fees (student_id, fee_id, paid, paid_date) VALUES
(1,1,1,'2026-02-10'),(2,1,1,'2026-02-12'),(3,1,1,'2026-02-15'),(4,1,0,NULL),
(5,1,1,'2026-02-14'),(6,1,1,'2026-02-11'),(7,1,0,NULL),(8,1,1,'2026-02-16'),
(9,1,1,'2026-02-18'),(10,1,1,'2026-02-20'),(11,1,1,'2026-02-13'),(12,1,0,NULL),
(13,1,1,'2026-02-17'),(14,1,1,'2026-02-19'),(15,1,1,'2026-02-21'),(16,1,0,NULL),
(17,1,1,'2026-02-10'),(18,1,1,'2026-02-22'),(19,1,0,NULL),(20,1,1,'2026-02-23'),
(21,1,1,'2026-02-15'),(22,1,1,'2026-02-16'),(23,1,0,NULL),(24,1,1,'2026-02-18'),
(25,1,1,'2026-02-14'),(26,1,1,'2026-02-20'),(27,1,1,'2026-02-12'),(28,1,0,NULL),
(29,1,1,'2026-02-24'),(30,1,1,'2026-02-11'),(31,1,0,NULL),(32,1,1,'2026-02-15'),
(33,1,1,'2026-02-13'),(34,1,1,'2026-02-17'),(35,1,1,'2026-02-19'),(36,1,1,'2026-02-21'),
(37,1,1,'2026-02-10'),(38,1,0,NULL),(39,1,1,'2026-02-22'),(40,1,1,'2026-02-25'),
(41,1,1,'2026-02-14'),(42,1,1,'2026-02-16'),(43,1,1,'2026-02-18'),(44,1,1,'2026-02-20'),
(45,1,1,'2026-02-12'),(46,1,1,'2026-02-23'),(47,1,1,'2026-02-11'),(48,1,1,'2026-02-13'),
(49,1,1,'2026-02-24'),(50,1,1,'2026-02-15');

-- ============================================================
--  SEED: NOTICES
-- ============================================================
INSERT INTO notices (title, content, type, is_important, posted_by, created_at) VALUES
('Internal Assessment I Timetable','Internal Assessment I will be held from 15th March to 20th March 2026. Students are requested to prepare well and bring their hall tickets. Subjects covered: Python, Data Structures, DBMS, Computer Networks.','Exam',1,1,'2026-03-05 10:00:00'),
('Fee Payment Deadline – Second Semester','Second semester fee payment deadline is 31st March 2026. Students who do not pay before the deadline will be charged a fine of Rs.500. Please pay at the college accounts office or through the online portal.','Fee',1,1,'2026-02-28 09:30:00'),
('BCA Department Cultural Event 2026','The BCA Department Annual Cultural Event is scheduled on April 5th 2026. All students are invited to participate. Registration forms are available at the department office. Last date for registration: March 25, 2026.','Event',0,3,'2026-03-01 11:00:00'),
('Guest Lecture on Artificial Intelligence','A guest lecture on Artificial Intelligence and Machine Learning will be conducted on March 18, 2026 at 10:00 AM in the seminar hall. Speaker: Dr. R. Chandrasekaran, Professor, PSG College of Technology. Attendance is mandatory.','General',0,2,'2026-03-08 14:00:00'),
('Holiday Notice – College Annual Day','College will remain closed on March 14, 2026 for the Annual Day celebrations. Students are requested to attend the function held at 4:00 PM.','Holiday',0,1,'2026-03-07 16:00:00');

-- ============================================================
--  SEED: STUDY MATERIALS
-- ============================================================
INSERT INTO study_materials (title, subject_id, topic, description, file_name, file_type, uploaded_by, uploaded_at) VALUES
('Unit 1 – Introduction to Python',1,'Python Basics, Variables, Data Types','Complete notes for Unit 1 covering basics of Python programming language','python_unit1.pdf','pdf',1,'2026-02-10 10:00:00'),
('Unit 2 – Control Structures',1,'If-else, Loops, Break, Continue','Detailed notes on control flow in Python with examples','python_unit2.pdf','pdf',1,'2026-02-20 11:00:00'),
('Unit 3 – Functions and Recursion',1,'Functions, Lambda, Recursion','Notes on defining and calling functions, lambda expressions, and recursion','python_unit3.pdf','pdf',5,'2026-03-01 09:30:00'),
('Arrays and Linked Lists',2,'Arrays, Singly & Doubly Linked List','Comprehensive notes on arrays and linked list operations with diagrams','ds_unit1.pdf','pdf',1,'2026-02-15 10:00:00'),
('Stack and Queue Operations',2,'Stack, Queue, Priority Queue','Stack and Queue implementation with diagrams and code examples','ds_unit2.pdf','pdf',1,'2026-02-25 11:00:00'),
('Introduction to DBMS',3,'Database Concepts, ER Model','Unit 1 notes – Introduction, ER diagrams, Keys and Constraints','dbms_unit1.pdf','pdf',2,'2026-02-12 10:00:00'),
('SQL Commands – DDL & DML',3,'CREATE, INSERT, UPDATE, DELETE, SELECT','All SQL commands with syntax and examples','dbms_sql.pdf','pdf',2,'2026-03-03 14:00:00'),
('HTML & CSS Fundamentals',5,'HTML Tags, CSS Styling','Beginner to intermediate notes on HTML and CSS','web_unit1.pdf','pdf',3,'2026-02-18 10:00:00'),
('Computer Networks – OSI Model',4,'OSI Layers, TCP/IP','OSI 7 layer model explained with diagrams and protocol details','cn_osi.pdf','pdf',2,'2026-02-22 11:00:00'),
('OS – Process Management',6,'Processes, Threads, Scheduling','Process lifecycle, states, and CPU scheduling algorithms','os_process.pdf','pdf',4,'2026-03-05 09:00:00');

-- ============================================================
--  SEED: COLLEGE MAIL
-- ============================================================
INSERT INTO college_mail (from_email, subject, body, category, sent_at) VALUES
('admin@cttewc.edu.in','Student ID Card Distribution','Dear Students, Your new ID cards are ready for collection at the administrative office between 9 AM to 4 PM on all working days. Please bring your previous ID card for exchange.','Administrative','2026-03-05 09:00:00'),
('exam@cttewc.edu.in','Internal Assessment Hall Ticket','Hall tickets for Internal Assessment I are available for download from the student portal. Physical copies will also be distributed in class. Any discrepancies must be reported to the exam cell.','Examination','2026-03-06 10:00:00'),
('placement@cttewc.edu.in','Campus Placement Drive – TCS','TCS is visiting our campus for placement on April 10, 2026. Eligible criteria: BCA final year students with 60% aggregate or above. Register at the placement cell before March 31.','Placement','2026-03-07 11:00:00'),
('library@cttewc.edu.in','Library Book Return Reminder','All borrowed books must be returned by March 20, 2026. Fine of Rs.2 per day will be charged after the due date. Please ensure timely return to avoid inconvenience.','Library','2026-03-08 09:00:00'),
('sports@cttewc.edu.in','Inter-Collegiate Sports Meet Registration','Students interested in participating in the Inter-Collegiate Sports Meet on April 20, 2026 should register at the sports department by March 30. Events: Cricket, Volleyball, Badminton, Chess, Athletics.','Sports','2026-03-09 14:00:00');

-- ============================================================
--  USEFUL VIEWS FOR REPORTS
-- ============================================================

-- View: Student attendance percentage per subject
CREATE OR REPLACE VIEW v_attendance_summary AS
SELECT
  s.id AS student_id, s.roll_no, s.name, s.section,
  sub.name AS subject,
  COUNT(a.id) AS total_classes,
  SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) AS present,
  SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) AS absent,
  ROUND(SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) * 100.0 / COUNT(a.id), 2) AS percentage
FROM students s
JOIN attendance a ON s.id = a.student_id
JOIN subjects sub ON a.subject_id = sub.id
GROUP BY s.id, sub.id;

-- View: Students with fee details
CREATE OR REPLACE VIEW v_fee_status AS
SELECT
  s.roll_no, s.name, s.section,
  fs.semester, fs.tuition_fee, fs.lab_fee, fs.exam_fee, fs.other_fee,
  (fs.tuition_fee + fs.lab_fee + fs.exam_fee + fs.other_fee) AS total_fee,
  sf.paid, sf.paid_date, sf.fine_added,
  fs.deadline
FROM students s
JOIN student_fees sf ON s.id = sf.student_id
JOIN fee_structure fs ON sf.fee_id = fs.id;

-- ============================================================
--  PASSWORD NOTE:
--  All passwords are stored as plain text in this demo.
--  In PRODUCTION, use PHP password_hash() and password_verify()
--  Example: $hash = password_hash($dob, PASSWORD_BCRYPT);
-- ============================================================
