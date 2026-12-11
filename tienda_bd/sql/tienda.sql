-- =====================================================
-- Programación Web II - Base de datos TIENDA
-- Ejecutar en phpMyAdmin (pestaña SQL) o en la consola MySQL de XAMPP
-- =====================================================

DROP DATABASE IF EXISTS tienda;
CREATE DATABASE tienda CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda;

-- Tabla PRODUCTO
CREATE TABLE producto (
    id_producto  INT AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(100)  NOT NULL,
    descripcion  VARCHAR(255)  NOT NULL,
    precio       DECIMAL(10,2) NOT NULL CHECK (precio > 0),
    stock        INT           NOT NULL DEFAULT 0 CHECK (stock >= 0)
) ENGINE=InnoDB;

-- Tabla CLIENTE
CREATE TABLE cliente (
    id_cliente   INT AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(100) NOT NULL,
    email        VARCHAR(120) NOT NULL UNIQUE,
    direccion    VARCHAR(200) NOT NULL
) ENGINE=InnoDB;

-- Tabla COMPRA (claves foráneas hacia PRODUCTO y CLIENTE)
CREATE TABLE compra (
    id_compra    INT AUTO_INCREMENT PRIMARY KEY,
    cantidad     INT           NOT NULL CHECK (cantidad > 0),
    total        DECIMAL(10,2) NOT NULL,
    fecha        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_producto  INT NOT NULL,
    id_cliente   INT NOT NULL,
    CONSTRAINT fk_compra_producto FOREIGN KEY (id_producto)
        REFERENCES producto(id_producto) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_compra_cliente FOREIGN KEY (id_cliente)
        REFERENCES cliente(id_cliente) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Usuario de la aplicación con privilegios mínimos (conexión segura:
-- la app no usa root). Si prefieres usar root en XAMPP, omite estas líneas
-- y cambia el usuario en includes/conexion.php.
CREATE USER IF NOT EXISTS 'tienda_app'@'localhost' IDENTIFIED BY 'Tienda2026!';
GRANT SELECT, INSERT, UPDATE ON tienda.* TO 'tienda_app'@'localhost';
FLUSH PRIVILEGES;
