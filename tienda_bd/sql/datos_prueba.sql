-- =====================================================
-- Datos de prueba (OPCIONAL): solo si quieres cargar todo de una vez.
-- Lo ideal para la tarea es ingresar productos, clientes y compras
-- desde los formularios y tomar capturas de pantalla.
-- =====================================================
USE tienda;

INSERT INTO producto (nombre, descripcion, precio, stock) VALUES
('Notebook Lenovo IdeaPad 3', 'Ryzen 5, 8 GB RAM, SSD 512 GB, 15.6"', 549990, 15),
('Mouse Logitech M170',       'Mouse inalámbrico 2.4 GHz',               9990, 50),
('Monitor Samsung 24"',       'Full HD 75 Hz, panel IPS',              129990, 20),
('Teclado Redragon Kumara',   'Teclado mecánico switch Outemu Blue',    34990, 25);

INSERT INTO cliente (nombre, email, direccion) VALUES
('Camila Rojas',   'camila.rojas@correo.cl',   'Av. Providencia 1234, Santiago'),
('Diego Muñoz',    'diego.munoz@correo.cl',    'Calle Prat 456, Valparaíso'),
('Valentina Soto', 'valentina.soto@correo.cl', 'O''Higgins 789, Concepción');

-- 10 compras: Camila 4, Diego 4, Valentina 2  (total = cantidad * precio)
INSERT INTO compra (cantidad, total, fecha, id_producto, id_cliente) VALUES
(1, 549990, '2026-11-02 10:15:00', 1, 1),
(2,  19980, '2026-11-03 12:40:00', 2, 1),
(1, 129990, '2026-11-05 18:05:00', 3, 1),
(1,  34990, '2026-11-08 09:30:00', 4, 1),
(3,  29970, '2026-11-04 16:20:00', 2, 2),
(2, 259980, '2026-11-06 11:00:00', 3, 2),
(1, 549990, '2026-11-10 15:45:00', 1, 2),
(2,  69980, '2026-11-12 20:10:00', 4, 2),
(1,   9990, '2026-11-09 13:25:00', 2, 3),
(1, 129990, '2026-11-14 17:50:00', 3, 3);

-- Descontar del stock lo vendido
UPDATE producto p
SET p.stock = p.stock - (SELECT COALESCE(SUM(c.cantidad),0) FROM compra c WHERE c.id_producto = p.id_producto);
