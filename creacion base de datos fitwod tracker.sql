CREATE DATABASE IF NOT EXISTS fitwod_tracker
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE fitwod_tracker;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    peso_corporal DECIMAL(5,2) NULL,
    altura INT NULL,
    nivel ENUM('Principiante', 'Intermedio', 'RX') DEFAULT 'Intermedio',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);