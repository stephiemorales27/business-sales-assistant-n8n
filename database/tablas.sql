-- Database for the sales assistant (practice project)
-- Engine: MariaDB / MySQL (XAMPP). Run in phpMyAdmin > SQL tab.

CREATE DATABASE IF NOT EXISTS asistente_workana CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE asistente_workana;

-- One row per qualified or handed-off conversation (updated with each message of the same session)
CREATE TABLE IF NOT EXISTS leads_calificados (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  session_id VARCHAR(100) NOT NULL,
  empresa VARCHAR(255) NULL,
  tamano_proyecto VARCHAR(255) NULL,
  urgencia VARCHAR(255) NULL,
  estado VARCHAR(50) DEFAULT 'derivado',
  motivo_derivacion TEXT NULL,
  UNIQUE KEY uq_session (session_id)
);

-- One row per customer message and assistant reply
CREATE TABLE IF NOT EXISTS historial_conversaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  session_id VARCHAR(100),
  mensaje_cliente TEXT,
  respuesta TEXT,
  intencion VARCHAR(50),
  derivar TINYINT(1) DEFAULT 0,
  motivo_derivacion TEXT NULL
);
