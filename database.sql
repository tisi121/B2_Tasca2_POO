-- Crea la base de dades de l'aplicació sense esborrar dades existents.
CREATE DATABASE IF NOT EXISTS mini_mvc
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mini_mvc;

CREATE TABLE IF NOT EXISTS tasques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO tasques (nom) VALUES
    ('Comprar pa'),
    ('Estudiar PHP'),
    ('Fer exercici'),
    ('Fer una presentació'),
    ('Preparar la defensa del projecte');