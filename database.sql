CREATE DATABASE IF NOT EXISTS dziennik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dziennik;

-- ---------------------------------------------------------------------------
-- Tabele
-- ---------------------------------------------------------------------------

CREATE TABLE users (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    name             VARCHAR(100) NOT NULL,
    email            VARCHAR(190) NOT NULL UNIQUE,
    password         VARCHAR(255) NOT NULL,
    role             ENUM('admin', 'teacher', 'student') NOT NULL DEFAULT 'student',
    active           TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE grades (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    teacher_id INT NULL,
    subject    VARCHAR(80) NOT NULL,
    value      TINYINT NOT NULL CHECK (value BETWEEN 1 AND 6),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE grade_history (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    grade_id    INT NOT NULL,
    editor_name VARCHAR(100) NOT NULL,
    old_value   TINYINT NULL,
    new_value   TINYINT NOT NULL,
    changed_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (grade_id) REFERENCES grades(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------------
-- Dane testowe (hasło wszystkich kont: Test1234!)
-- ---------------------------------------------------------------------------

INSERT INTO users (id, name, email, password, role, active) VALUES
    (1, 'Administrator',   'admin@example.com',   '$2y$12$6nh9sCBMQAhDEDjEeFqXU.jjw96y1XPsXH3lWrt5bd3ZBdmcDdloe', 'admin',   1),
    (2, 'Anna Nowak',      'teacher@example.com', '$2y$12$6nh9sCBMQAhDEDjEeFqXU.jjw96y1XPsXH3lWrt5bd3ZBdmcDdloe', 'teacher', 1),
    (3, 'Jan Kowalski',    'student@example.com', '$2y$12$6nh9sCBMQAhDEDjEeFqXU.jjw96y1XPsXH3lWrt5bd3ZBdmcDdloe', 'student', 1),
    (4, 'Maria Zielińska', 'maria@example.com',   '$2y$12$6nh9sCBMQAhDEDjEeFqXU.jjw96y1XPsXH3lWrt5bd3ZBdmcDdloe', 'student', 1);

INSERT INTO grades (id, student_id, teacher_id, subject, value) VALUES
    (1, 3, 2, 'Matematyka',  5),
    (2, 3, 2, 'Informatyka', 4),
    (3, 4, 2, 'Matematyka',  3);

INSERT INTO grade_history (grade_id, editor_name, old_value, new_value) VALUES
    (1, 'Anna Nowak', NULL, 4),
    (1, 'Anna Nowak', 4,    5),
    (2, 'Anna Nowak', NULL, 4),
    (3, 'Anna Nowak', NULL, 3);
