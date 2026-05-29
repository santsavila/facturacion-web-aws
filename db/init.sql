CREATE DATABASE IF NOT EXISTS facturacion_db;
USE facturacion_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(120) NOT NULL UNIQUE,
    rol VARCHAR(50) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    identificacion VARCHAR(20) NOT NULL,
    telefono VARCHAR(20),
    correo VARCHAR(120),
    direccion VARCHAR(150),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS razon_social (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_empresa VARCHAR(150) NOT NULL,
    ruc VARCHAR(20) NOT NULL,
    direccion VARCHAR(150),
    telefono VARCHAR(20),
    correo VARCHAR(120)
);

CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    categoria_id INT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

CREATE TABLE IF NOT EXISTS facturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

CREATE TABLE IF NOT EXISTS factura_detalle (
    id INT AUTO_INCREMENT PRIMARY KEY,
    factura_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (factura_id) REFERENCES facturas(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

INSERT INTO usuarios (nombre, correo, rol) VALUES
('Administrador', 'admin@facturacion.com', 'Administrador'),
('Vendedor', 'vendedor@facturacion.com', 'Vendedor');

INSERT INTO clientes (nombre, identificacion, telefono, correo, direccion) VALUES
('Cliente General', '9999999999', '0999999999', 'cliente@demo.com', 'Ibarra - Ecuador');

INSERT INTO razon_social (nombre_empresa, ruc, direccion, telefono, correo) VALUES
('Empresa Demo Facturación', '1000000000001', 'Ibarra - Ecuador', '062000000', 'empresa@demo.com');

INSERT INTO categorias (nombre, descripcion) VALUES
('Tecnología', 'Productos tecnológicos'),
('Papelería', 'Productos de oficina y papelería'),
('Servicios', 'Servicios profesionales');

INSERT INTO productos (nombre, categoria_id, precio, stock) VALUES
('Laptop Lenovo', 1, 750.00, 10),
('Mouse inalámbrico', 1, 15.50, 30),
('Resma de papel A4', 2, 4.75, 50),
('Servicio de mantenimiento', 3, 35.00, 20);
