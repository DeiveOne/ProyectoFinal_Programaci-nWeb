-- Crear y usar la base de datos
CREATE DATABASE IF NOT EXISTS db_abogados CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_abogados;

-- Eliminar tablas existentes en orden inverso de dependencia (para evitar conflictos de llaves foráneas)
DROP TABLE IF EXISTS asunto_procurador;
DROP TABLE IF EXISTS asunto;
DROP TABLE IF EXISTS cliente;
DROP TABLE IF EXISTS usuario;

-- 1. Tabla unificada de Usuarios (Admins y Procuradores - Rol obligatorio sin default)
CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    dni VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('Admin', 'Procurador') NOT NULL,
    token_recuperacion VARCHAR(255) DEFAULT NULL,
    expira_token DATETIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Tabla de Clientes
CREATE TABLE cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    dni VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    telefono VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tabla de Asuntos / Expedientes
CREATE TABLE asunto (
    num_expediente INT AUTO_INCREMENT PRIMARY KEY,
    fecha_inicio DATE NOT NULL,
    fecha_archivo DATE DEFAULT NULL,
    estado VARCHAR(50) NOT NULL DEFAULT 'En Trámite',
    id_cliente INT NOT NULL,
    CONSTRAINT fk_asunto_cliente 
        FOREIGN KEY (id_cliente) 
        REFERENCES cliente(id_cliente) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- 4. Relación entre asuntos y procuradores (un usuario puede llevar varios asuntos)
CREATE TABLE asunto_procurador (
    num_expediente INT NOT NULL,
    id_usuario INT NOT NULL,
    PRIMARY KEY (num_expediente, id_usuario),
    CONSTRAINT fk_ap_asunto FOREIGN KEY (num_expediente)
        REFERENCES asunto(num_expediente) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_ap_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
