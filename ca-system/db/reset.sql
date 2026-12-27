-- ============================================================
-- RESET — wipe ALL data, keep only the admin login
-- Purpose: start completely blank (no test data, no samples)
-- Safe to run any time. Admin login: admin / CatucAdmin#2026
-- ============================================================

USE catuc_ca;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE final_grades;
TRUNCATE TABLE scores;
TRUNCATE TABLE assessments;
TRUNCATE TABLE enrollment;
TRUNCATE TABLE courses;
TRUNCATE TABLE students;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

-- The ONLY account: administrator (you)
INSERT INTO users (matricule, name, email, password_hash, role) VALUES
('admin', 'System Administrator', 'admin@catuc.local',
 '$2y$10$8aBdnqaBSBbWZjQOSNJCb./6f2QcI9mnU4290y2u6.Kro4ZLpO.l2',
 'admin');
