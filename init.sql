CREATE DATABASE IF NOT EXISTS prueba;
USE prueba;

CREATE TABLE personas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

INSERT INTO personas (nombre) VALUES ('Iker Vielva');
