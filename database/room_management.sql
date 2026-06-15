CREATE DATABASE IF NOT EXISTS room_management_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE room_management_db;

DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(30) NOT NULL UNIQUE,
    title VARCHAR(150) NOT NULL,
    city VARCHAR(100) NOT NULL,
    room_type VARCHAR(80) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    status ENUM('Available', 'Unavailable', 'Rented') NOT NULL DEFAULT 'Available',
    description TEXT,
    image_path VARCHAR(255),
    thumb_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (email, password) VALUES
('admin@room.com', '$2y$12$20nQZjAH0brif3cJ5.9iEud5Yc6.pqrTIX8SP0gqzrfOFBHZ4F/6y');

INSERT INTO rooms (room_number, title, city, room_type, price, status, description) VALUES
('A101', 'Single Room Near Campus', 'Busan', 'Single', 350000.00, 'Available', 'Clean single room suitable for one student.'),
('B203', 'Studio Room with Kitchen', 'Seoul', 'Studio', 650000.00, 'Available', 'Private studio room with small kitchen and bathroom.'),
('C305', 'Shared Room Budget Option', 'Daegu', 'Shared', 250000.00, 'Rented', 'Affordable shared room for students.');
