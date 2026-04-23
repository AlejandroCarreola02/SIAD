create database sistema_clientes;
use sistema_clientes;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO usuarios (usuario, password)
VALUES ('carreola', '$2y$10$O0CJzkCpYHGxAlr8rsWw0.cxABmNQdtNAn.eswrXM9Erd0acVZ4L6');

CREATE TABLE clientes (

id INT AUTO_INCREMENT PRIMARY KEY,
fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

nombre_responsable VARCHAR(120) NOT NULL,
empresa_estudiante VARCHAR(150),

correo VARCHAR(120),
telefono1 VARCHAR(30),
telefono2 VARCHAR(30),

direccion TEXT,

usuario_creador INT

);

select * from clientes;
TRUNCATE TABLE clientes;

TRUNCATE TABLE proyectos;
TRUNCATE TABLE clientes;

SET FOREIGN_KEY_CHECKS = 0;

TRUNCATE TABLE proyectos;
TRUNCATE TABLE clientes;

SET FOREIGN_KEY_CHECKS = 1;
CREATE TABLE proyectos (

id INT AUTO_INCREMENT PRIMARY KEY,

cliente_id INT NOT NULL,

nombre_proyecto VARCHAR(150) NOT NULL,

tipo_proyecto VARCHAR(100),

estado ENUM('pendiente','urgente','completado') DEFAULT 'pendiente',

fecha_inicio DATE,

fecha_entrega DATE,

horario VARCHAR(100),

observaciones TEXT,

requerimientos TEXT,

fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

usuario_creador INT,

FOREIGN KEY (cliente_id) REFERENCES clientes(id)

);

ALTER TABLE proyectos 
ADD descripcion TEXT AFTER nombre_proyecto;

drop table proyectos;

CREATE TABLE pagos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    proyecto_id INT NOT NULL,
    total_cotizacion DECIMAL(12,2) DEFAULT 0,
    total_pagado DECIMAL(12,2) DEFAULT 0,
    restante DECIMAL(12,2) AS (total_cotizacion - total_pagado) STORED,
    estado_pago ENUM('pendiente','pagado','cancelado') DEFAULT 'pendiente',
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id)
);