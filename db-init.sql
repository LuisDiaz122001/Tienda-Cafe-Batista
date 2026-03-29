-- db-init.sql
-- Ejecuta este script en MySQL (phpMyAdmin o consola) para preparar la base de datos

CREATE DATABASE IF NOT EXISTS tienda_cafe CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE tienda_cafe;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  telefono VARCHAR(30) NULL,
  direccion VARCHAR(255) NULL,
  ciudad VARCHAR(80) NULL,
  pais VARCHAR(80) NULL,
  rol ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  creado_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE
);

-- Categorías iniciales
INSERT IGNORE INTO categorias (nombre) VALUES
('Espressos'),
('Cappuccinos'),
('Americanos'),
('Bebidas Frías'),
('Tés'),
('Pasteles'),
('Accesorios');

CREATE TABLE IF NOT EXISTS productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(200) NOT NULL,
  descripcion TEXT NULL,
  precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  precio_anterior DECIMAL(10,2) NULL,
  descuento INT NULL,
  stock INT NOT NULL DEFAULT 0,
  categoria_id INT NULL,
  imagen VARCHAR(255) NULL,
  ventas INT NOT NULL DEFAULT 0,
  creado_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  estado ENUM('pendiente','pagado','enviado','cancelado') NOT NULL DEFAULT 'pendiente',
  creado_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS detalle_pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  producto_id INT NOT NULL,
  cantidad INT NOT NULL DEFAULT 1,
  precio_unitario DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
  FOREIGN KEY (producto_id) REFERENCES productos(id)
);

CREATE TABLE IF NOT EXISTS reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  producto_id INT NOT NULL,
  rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  comentario TEXT NULL,
  creado_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
);

-- Registro admin inicial
INSERT INTO usuarios (nombre, email, password, rol)
VALUES ('Admin Tienda', 'admin@baristas.com', '$2y$10$KvJ3NtwEI9aFZa4CPCaGWOzCQhy7RH0VfC4h/eIdnxPV1DMGuVnjy', 'admin');
