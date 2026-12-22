-- Attendance Management Table
USE teacher_management;

-- Teacher attendance table
CREATE TABLE IF NOT EXISTS teacher_attendance (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT UNSIGNED NOT NULL,
    school_id INT UNSIGNED NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('present', 'absent', 'late', 'half_day', 'on_leave', 'sick', 'authorized_absence') NOT NULL,
    check_in_time TIME,
    check_out_time TIME,
    notes TEXT,
    recorded_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_attendance (teacher_id, attendance_date),
    INDEX idx_teacher_date (teacher_id, attendance_date),
    INDEX idx_school_date (school_id, attendance_date),
    INDEX idx_status (status),
    INDEX idx_attendance_date (attendance_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Display result
SELECT 'Attendance table created successfully!' as Status;
