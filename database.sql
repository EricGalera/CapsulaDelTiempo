CREATE DATABASE IF NOT EXISTS capsula;

USE capsula;

CREATE TABLE IF NOT EXISTS autores (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    apodo VARCHAR(80) NOT NULL UNIQUE,
    color_favorito VARCHAR(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS capsulas (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    mensaje TEXT NOT NULL,
    fecha_creacion DATETIME NOT NULL,
    fecha_apertura DATE NOT NULL,
    id_autor INT(11) NOT NULL,
    KEY id_autor (id_autor),
    CONSTRAINT capsulas_ibfk_1 FOREIGN KEY (id_autor) REFERENCES autores(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
