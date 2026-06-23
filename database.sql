CREATE DATABASE IF NOT EXISTS employee_db;
USE employee_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Ku dar gudoomiyaha koowaad (Admin) -> Password-ku waa: nuur123
INSERT INTO users (name, email, password, role) 
VALUES ('Admin User', 'nurkafi@system.com', '$2y$10$wI5f67QhM4vUj2yJgT3SDeB0Nq5.9K6P1bT8MClb5aI2V2DfZ9Z2.', 'Admin')
ON DUPLICATE KEY UPDATE id=id;