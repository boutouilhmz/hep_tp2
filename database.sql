-- Script de création de la base de données
CREATE DATABASE IF NOT EXISTS formulaire_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE formulaire_db;

-- Table pour les soumissions de formulaire
CREATE TABLE IF NOT EXISTS submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    email VARCHAR(255) NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table pour l'admin
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insérer un admin par défaut (mot de passe: admin123)
INSERT INTO admin_users (username, password) VALUES 
('admin', '$2y$10$8VrSOUPrb1KPefzyzQcRpOBqRJuYl57s0HNaW66Pm93tdpxMla3zm');