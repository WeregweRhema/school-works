-- ============================================================
-- CATUC CA System — hosting import (free host / phpMyAdmin)
-- ============================================================
-- DIFFERENCE from schema.sql: NO CREATE DATABASE / USE statements.
-- Free hosts (InfinityFree etc.) create the database for you with
-- their own name, and you cannot run CREATE DATABASE yourself.
--
-- HOW TO IMPORT:
--   phpMyAdmin -> click YOUR database in the left tree ->
--   Import tab -> choose this file -> Go.
-- Tables land in the database you had selected. Blank system:
-- only the admin login is seeded (admin / CatucAdmin#2026).
-- ============================================================


SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS final_grades, scores, assessments, enrollment, courses, students, users;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- users: everyone who logs in (admin | lecturer | student)
-- ------------------------------------------------------------
CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  matricule     VARCHAR(30)  NOT NULL UNIQUE,          -- login ID (e.g. 464224, drnchuforr3052, admin)
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,                 -- password_hash() only â€” never plaintext (F17)
  role          ENUM('admin','lecturer','student') NOT NULL,
  active        TINYINT(1)   NOT NULL DEFAULT 1,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- students: student profile linked to a user account
-- ------------------------------------------------------------
CREATE TABLE students (
  id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id  INT UNSIGNED NOT NULL UNIQUE,
  program  VARCHAR(100) NULL,
  year_level TINYINT UNSIGNED NULL,
  CONSTRAINT fk_students_user FOREIGN KEY (user_id)
    REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- courses: a course offered in a semester, assigned to a lecturer
-- ca_max / exam_max configurable per course (answers open Q1: 30 or 40)
-- ------------------------------------------------------------
CREATE TABLE courses (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code        VARCHAR(20)  NOT NULL,                   -- e.g. CSC 204
  title       VARCHAR(150) NOT NULL,
  lecturer_id INT UNSIGNED NOT NULL,
  ca_max      DECIMAL(5,1) NOT NULL DEFAULT 30,        -- CA /30 = practical 10 + assignment 10 + written 10
  exam_max    DECIMAL(5,1) NOT NULL DEFAULT 60,        -- exam /60
  att_max     DECIMAL(5,1) NOT NULL DEFAULT 10,        -- attendance /10 (CATUC rule: 10+30+60=100)
  pass_mark   DECIMAL(5,2) NOT NULL DEFAULT 50.00,     -- percent to pass
  available   TINYINT(1)  NOT NULL DEFAULT 0,           -- 1 = published, students may self-enroll (F3 v1.1)
  semester    VARCHAR(30)  NOT NULL DEFAULT '2026/27',
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_course (code, semester),
  CONSTRAINT fk_courses_lecturer FOREIGN KEY (lecturer_id)
    REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- enrollment: which students take which course
-- ------------------------------------------------------------
CREATE TABLE enrollment (
  student_id  INT UNSIGNED NOT NULL,
  course_id   INT UNSIGNED NOT NULL,
  enrolled_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (student_id, course_id),
  CONSTRAINT fk_enroll_student FOREIGN KEY (student_id)
    REFERENCES students (id) ON DELETE CASCADE,
  CONSTRAINT fk_enroll_course FOREIGN KEY (course_id)
    REFERENCES courses (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- assessments: one graded activity within a course
-- weight_pct must sum to 100 within each course (F6, validated in PHP)
-- kind groups components for the CATUC totals:
--   attendance â†’ the /10 block Â· ca â†’ practical+assignment+written (/30)
--   exam â†’ the /60 block Â· contributes = (marks / max) * weight
-- ------------------------------------------------------------
CREATE TABLE assessments (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_id   INT UNSIGNED NOT NULL,
  name        VARCHAR(100) NOT NULL,                   -- e.g. Quiz 1, Mid-term, Assignment
  weight_pct  DECIMAL(5,2) NOT NULL,                   -- e.g. 10.00, 20.00, 70.00
  max_marks   DECIMAL(6,2) NOT NULL,                   -- e.g. 10, 60
  kind        ENUM('attendance','ca','exam') NOT NULL DEFAULT 'ca',
  sort_order  SMALLINT     NOT NULL DEFAULT 0,
  CONSTRAINT fk_assess_course FOREIGN KEY (course_id)
    REFERENCES courses (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- scores: raw marks â€” edited often; every save triggers recalc (F8)
-- one row per (assessment, student): re-entering a score = UPDATE
-- ------------------------------------------------------------
CREATE TABLE scores (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  assessment_id INT UNSIGNED NOT NULL,
  student_id    INT UNSIGNED NOT NULL,
  marks         DECIMAL(6,2) NOT NULL,
  entered_by    INT UNSIGNED NULL,                     -- user id of lecturer who entered it
  updated_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
                ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_score (assessment_id, student_id),
  CONSTRAINT fk_scores_assess FOREIGN KEY (assessment_id)
    REFERENCES assessments (id) ON DELETE CASCADE,
  CONSTRAINT fk_scores_student FOREIGN KEY (student_id)
    REFERENCES students (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- final_grades: compiled result per student per course (F9)
-- ca_total, exam, final_score are recomputed by calculate_CA()
-- ------------------------------------------------------------
CREATE TABLE final_grades (
  student_id   INT UNSIGNED NOT NULL,
  course_id    INT UNSIGNED NOT NULL,
  ca_total     DECIMAL(6,2) NULL,                      -- e.g. 31.50 out of ca_max
  exam_score   DECIMAL(6,2) NULL,
  final_score  DECIMAL(6,2) NULL,                      -- percent 0â€“100
  grade_letter VARCHAR(3)  NULL,                       -- A / B / C / D / F
  graded_at    TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
               ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (student_id, course_id),
  CONSTRAINT fk_final_student FOREIGN KEY (student_id)
    REFERENCES students (id) ON DELETE CASCADE,
  CONSTRAINT fk_final_course FOREIGN KEY (course_id)
    REFERENCES courses (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Seed admin account (F5 / open Q5)
-- Login:  matricule = admin
-- Password: CatucAdmin#2026   â† CHANGE AFTER FIRST LOGIN
-- Hash generated with PHP-compatible bcrypt (password_hash)
INSERT INTO users (matricule, name, email, password_hash, role) VALUES
('admin', 'System Administrator', 'admin@catuc.local',
 '$2y$10$8aBdnqaBSBbWZjQOSNJCb./6f2QcI9mnU4290y2u6.Kro4ZLpO.l2',
 'admin');

-- ------------------------------------------------------------
-- SAMPLE DATA (added by data lead â€” Day 3, for demo/screenshots)
-- One lecturer + 3 students + 1 course + assessments with weights
-- ------------------------------------------------------------
-- INSERT INTO users (matricule, name, password_hash, role) VALUES
-- ('drnchuforr3052', 'Dr. Nchufor', '<hash>', 'lecturer'),
-- ('464224', 'Ndi Rosine', '<hash>', 'student'), ...
-- INSERT INTO courses (code, title, lecturer_id) VALUES
-- ('CSC 204', 'Data Structures', 2);
-- INSERT INTO assessments (course_id, name, weight_pct, max_marks) VALUES
-- (1, 'Assignment', 10.00, 20), (1, 'Mid-term', 20.00, 40), (1, 'Final Exam', 70.00, 140);
