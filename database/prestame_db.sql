-- Base de datos de PRÉSTAME
-- Se ejecuta con instalar_bd.php (separa las sentencias por punto y coma,
-- por eso los textos de este archivo no llevan punto y coma dentro).
-- Se puede ejecutar varias veces sin perder datos.

CREATE DATABASE IF NOT EXISTS prestame_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE prestame_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    telefono VARCHAR(20) NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre_categoria VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ubicaciones (
    id_ubicacion INT AUTO_INCREMENT PRIMARY KEY,
    ubicacion VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS objetos (
    id_objeto INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_categoria INT NULL,
    nombre VARCHAR(120) NOT NULL,
    descripcion TEXT NOT NULL,
    precio_dia DECIMAL(10,2) NOT NULL,
    ubicacion VARCHAR(100) NOT NULL,
    imagen VARCHAR(255) NULL,
    disponibilidad TINYINT(1) NOT NULL DEFAULT 1,
    fecha_publicacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_objeto_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    CONSTRAINT fk_objeto_categoria FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO categorias (nombre_categoria) VALUES
    ('Herramientas eléctricas'),
    ('Herramientas manuales'),
    ('Jardinería'),
    ('Construcción'),
    ('Limpieza'),
    ('Camping y aire libre'),
    ('Deportes'),
    ('Cocina y eventos'),
    ('Electrónica'),
    ('Otros');

INSERT IGNORE INTO ubicaciones (ubicacion) VALUES
    ('San José'),
    ('Alajuela'),
    ('Cartago'),
    ('Heredia'),
    ('Guanacaste'),
    ('Puntarenas'),
    ('Limón'),
    ('Escazú'),
    ('Santa Ana'),
    ('Curridabat'),
    ('Desamparados'),
    ('Tibás');
