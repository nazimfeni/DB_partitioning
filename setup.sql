CREATE DATABASE IF NOT EXISTS crud_demo;

USE crud_demo;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    age INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (name, email, age) VALUES
('Alice Smith', 'alice@example.com', 22),
('Bob Jones', 'bob@example.com', 25),
('Carol White', 'carol@example.com', 20);
