CREATE DATABASE IF NOT EXISTS clinica_dlm
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clinica_dlm;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS citas;
DROP TABLE IF EXISTS pacientes;
DROP TABLE IF EXISTS servicios;
DROP TABLE IF EXISTS usuarios;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE usuarios (
  id_usuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
  correo VARCHAR(120) NOT NULL UNIQUE,
  contrasena_hash VARCHAR(255) NOT NULL,
  rol ENUM('ADMINISTRADOR','RECEPCIONISTA','ODONTOLOGO') NOT NULL DEFAULT 'RECEPCIONISTA',
  estado BOOLEAN NOT NULL DEFAULT TRUE,
  fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pacientes (
  id_paciente INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  identificacion VARCHAR(30) NOT NULL UNIQUE,
  nombre VARCHAR(80) NOT NULL,
  apellidos VARCHAR(120) NOT NULL,
  fecha_nacimiento DATE NULL,
  telefono VARCHAR(25) NOT NULL,
  correo VARCHAR(120) NULL,
  direccion VARCHAR(255) NULL,
  estado BOOLEAN NOT NULL DEFAULT TRUE,
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE servicios (
  id_servicio INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE,
  descripcion VARCHAR(255) NULL,
  estado BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;

CREATE TABLE citas (
  id_cita INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_paciente INT UNSIGNED NOT NULL,
  id_servicio INT UNSIGNED NOT NULL,
  id_usuario_registra INT UNSIGNED NOT NULL,
  fecha_hora DATETIME NOT NULL,
  motivo VARCHAR(255) NULL,
  estado ENUM('PENDIENTE','APROBADA','CANCELADA','COMPLETADA') NOT NULL DEFAULT 'PENDIENTE',
  fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fecha_actualizacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_citas_paciente FOREIGN KEY (id_paciente) REFERENCES pacientes(id_paciente) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_citas_servicio FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_citas_usuario FOREIGN KEY (id_usuario_registra) REFERENCES usuarios(id_usuario) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_citas_fecha (fecha_hora),
  INDEX idx_citas_estado (estado),
  INDEX idx_citas_paciente (id_paciente)
) ENGINE=InnoDB;

INSERT INTO usuarios (nombre_usuario, correo, contrasena_hash, rol, estado) VALUES
('admin', 'admin@dlmclinic.com', '$2y$12$UeE21VIJDXkxDMr11Myl8ePGJZp4XW.mMf.opgo4phkIHCNgbzEg6', 'ADMINISTRADOR', TRUE),
('recepcion', 'recepcion@dlmclinic.com', '$2y$12$UeE21VIJDXkxDMr11Myl8ePGJZp4XW.mMf.opgo4phkIHCNgbzEg6', 'RECEPCIONISTA', TRUE),
('odontologo', 'odontologo@dlmclinic.com', '$2y$12$UeE21VIJDXkxDMr11Myl8ePGJZp4XW.mMf.opgo4phkIHCNgbzEg6', 'ODONTOLOGO', TRUE);

INSERT INTO servicios (nombre, descripcion, estado) VALUES
('Odontología general', 'Revisiones, diagnóstico y tratamientos dentales generales.', TRUE),
('Odontología preventiva', 'Limpiezas y controles periódicos.', TRUE),
('Odontología estética', 'Tratamientos estéticos para mejorar la sonrisa.', TRUE),
('Implantología', 'Reemplazo de piezas dentales mediante implantes.', TRUE),
('Restauraciones', 'Reparación de dientes dañados o desgastados.', TRUE),
('Ortodoncia', 'Corrección de la posición dental.', TRUE);

INSERT INTO pacientes (identificacion, nombre, apellidos, fecha_nacimiento, telefono, correo, direccion, estado) VALUES
('1-1111-0101','Ana','Pereira','2004-04-12','4375-4098','ana.pereira@example.com','San José, Costa Rica',TRUE),
('1-2222-0202','María','Ramírez','1973-09-21','2347-2893','maria.ramirez@example.com','Desamparados, San José',TRUE),
('1-3333-0303','Carlos','López','1982-02-05','2983-4837','carlos.lopez@example.com','San José, Costa Rica',TRUE),
('1-4444-0404','Alina','Vargas','2001-11-18','4039-2783','alina.vargas@example.com','Curridabat, San José',TRUE);

INSERT INTO citas (id_paciente, id_servicio, id_usuario_registra, fecha_hora, motivo, estado) VALUES
(3,1,2,'2026-12-10 09:00:00','Consulta general','PENDIENTE'),
(2,5,2,'2026-12-10 11:00:00','Revisión de resultados','APROBADA'),
(1,2,2,'2026-12-11 13:00:00','Cita de control','PENDIENTE'),
(4,1,2,'2026-12-11 15:00:00','Consulta general','PENDIENTE');
