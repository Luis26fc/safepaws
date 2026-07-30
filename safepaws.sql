-- =========================================================
-- SAFEPAWS - Sistema Web para Plataforma de Adopción
-- y Refugio de Mascotas
-- Modelo Relacional Completo
-- =========================================================

CREATE DATABASE IF NOT EXISTS safepaws;
USE safepaws;

-- ---------------------------------------------------------
-- Tabla: administradores
-- Usuarios que pueden iniciar sesión y administrar el sistema
-- ---------------------------------------------------------
CREATE TABLE administradores (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  clave VARCHAR(255) NOT NULL, -- se guarda con password_hash() de PHP
  nombre_completo VARCHAR(100) NOT NULL
);

-- ---------------------------------------------------------
-- Tabla: mascotas
-- ---------------------------------------------------------
CREATE TABLE mascotas (
  id_mascota INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  especie VARCHAR(20) NOT NULL,
  raza VARCHAR(50),
  edad INT(2),
  estado VARCHAR(20) DEFAULT 'Disponible', -- Disponible | En tratamiento | Adoptada
  ruta_imagen VARCHAR(255) NOT NULL,
  fecha_ingreso DATE NOT NULL DEFAULT (CURRENT_DATE)
);

-- ---------------------------------------------------------
-- Tabla: adoptantes
-- Personas/familias que solicitan adoptar
-- ---------------------------------------------------------
CREATE TABLE adoptantes (
  id_adoptante INT AUTO_INCREMENT PRIMARY KEY,
  nombre_completo VARCHAR(100) NOT NULL,
  cedula VARCHAR(20) NOT NULL UNIQUE,
  telefono VARCHAR(20) NOT NULL,
  direccion VARCHAR(150),
  email VARCHAR(100)
);

-- ---------------------------------------------------------
-- Tabla: adopciones
-- Relación N:M entre mascotas y adoptantes (una mascota se
-- adopta una vez de forma efectiva, pero el historial queda
-- registrado). Es la tabla que alimenta el módulo de Reporte.
-- ---------------------------------------------------------
CREATE TABLE adopciones (
  id_adopcion INT AUTO_INCREMENT PRIMARY KEY,
  id_mascota INT NOT NULL,
  id_adoptante INT NOT NULL,
  fecha_adopcion DATE NOT NULL,
  observaciones VARCHAR(255),
  CONSTRAINT fk_adopcion_mascota
    FOREIGN KEY (id_mascota) REFERENCES mascotas(id_mascota)
    ON DELETE CASCADE,
  CONSTRAINT fk_adopcion_adoptante
    FOREIGN KEY (id_adoptante) REFERENCES adoptantes(id_adoptante)
    ON DELETE CASCADE
);

-- ---------------------------------------------------------
-- Datos de prueba
-- ---------------------------------------------------------

-- Usuario administrador por defecto -> usuario: admin / clave: admin123
INSERT INTO administradores (usuario, clave, nombre_completo) VALUES
('admin', '$2b$12$0e0akcQvn/5I1MqqulsDjucUxBy5q4n6S7AlAL.IiAZ1UmBxv11vC', 'Administrador SafePaws');

-- Mascotas de ejemplo
INSERT INTO mascotas (nombre, especie, raza, edad, estado, ruta_imagen, fecha_ingreso) VALUES
('Firulais', 'Perro', 'Mestizo', 3, 'Disponible', 'imagenes/mascotas/default.png', '2026-05-10'),
('Michi', 'Gato', 'Siames', 2, 'Disponible', 'imagenes/mascotas/default.png', '2026-05-15'),
('Rocky', 'Perro', 'Pastor Aleman', 4, 'En tratamiento', 'imagenes/mascotas/default.png', '2026-06-01'),
('Luna', 'Gato', 'Comun Europeo', 1, 'Adoptada', 'imagenes/mascotas/default.png', '2026-04-20'),
('Toby', 'Otro', 'Conejo', 1, 'Disponible', 'imagenes/mascotas/default.png', '2026-06-10');

-- Adoptantes de ejemplo
INSERT INTO adoptantes (nombre_completo, cedula, telefono, direccion, email) VALUES
('Maria Perez', 'V-12345678', '0414-1234567', 'Cabudare, Lara', 'maria.perez@email.com');

-- Adopción de ejemplo (Luna fue adoptada por Maria Perez)
INSERT INTO adopciones (id_mascota, id_adoptante, fecha_adopcion, observaciones) VALUES
(4, 1, '2026-05-01', 'Adopcion exitosa, seguimiento a 30 dias programado.');
