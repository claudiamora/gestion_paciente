
CREATE DATABASE IF NOT EXISTS pacientes;
USE pacientes;

CREATE TABLE departamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100)
);

CREATE TABLE municipios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    departamento_id INT,
    nombre VARCHAR(100),
    FOREIGN KEY (departamento_id) REFERENCES departamentos(id)
);

CREATE TABLE tipos_documento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50)
);

CREATE TABLE genero (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50)
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100),
    password VARCHAR(255)
);

CREATE TABLE paciente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_documento_id INT,
    numero_documento VARCHAR(50),
    nombre1 VARCHAR(50),
    nombre2 VARCHAR(50),
    apellido1 VARCHAR(50),
    apellido2 VARCHAR(50),
    genero_id INT,
    departamento_id INT,
    municipio_id INT,
    correo VARCHAR(100),
    foto VARCHAR(255),
    FOREIGN KEY (tipo_documento_id) REFERENCES tipos_documento(id),
    FOREIGN KEY (genero_id) REFERENCES genero(id),
    FOREIGN KEY (departamento_id) REFERENCES departamentos(id),
    FOREIGN KEY (municipio_id) REFERENCES municipios(id)
);

INSERT INTO departamentos (nombre) VALUES
('Antioquia'), ('Cundinamarca'), ('Valle'), ('Atlántico'), ('Santander');

INSERT INTO municipios (departamento_id, nombre) VALUES
(1,'Medellín'), (1,'Envigado'),
(2,'Bogotá'), (2,'Soacha'),
(3,'Cali'), (3,'Palmira'),
(4,'Barranquilla'), (4,'Soledad'),
(5,'Bucaramanga'), (5,'Floridablanca');

INSERT INTO tipos_documento (nombre) VALUES
('Cédula'), ('Pasaporte');

INSERT INTO genero (nombre) VALUES
('Masculino'), ('Femenino');

INSERT INTO users (email, password)
VALUES ('admin@test.com', SHA2('1234567890',256)
);