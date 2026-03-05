-- database.sql
CREATE DATABASE IF NOT EXISTS whatsapp_clone;
USE whatsapp_clone;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20),
    profile_pic VARCHAR(255) DEFAULT 'default.png',
    status_msg VARCHAR(255) DEFAULT 'Available',
    bio TEXT,
    last_seen DATETIME,
    is_online BOOLEAN DEFAULT FALSE,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE chats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT,
    media_url VARCHAR(255),
    media_type ENUM('image', 'video', 'document', 'audio', 'none') DEFAULT 'none',
    status ENUM('sent', 'delivered', 'read') DEFAULT 'sent',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Additional tables for groups, statuses, etc. can be added here
ALTER TABLE users ADD COLUMN role ENUM('user', 'admin') DEFAULT 'user';