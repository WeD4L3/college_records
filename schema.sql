CREATE DATABASE IF NOT EXISTS college_records;

USE college_records;

CREATE TABLE
    IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(15) NOT NULL,
        course VARCHAR(100) NOT NULL
    );