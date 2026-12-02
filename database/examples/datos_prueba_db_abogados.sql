-- Datos ficticios y reutilizables para probar LexGestión Jurídica en db_abogados.
-- No elimina registros. INSERT IGNORE evita duplicar personas y expedientes.
-- Restablece la clave de las tres cuentas de prueba a Prueba123.
-- Todas las personas, direcciones y teléfonos de este archivo son inventados.
-- No usar estas cuentas en una instalación pública.

USE db_abogados;

INSERT IGNORE INTO usuario (dni, nombre, email, password, rol) VALUES
('999990001', 'Mariana Torres Cárdenas', 'admin.demo@example.test', '$2y$12$N0tUnQGPTrEiDT0H9NwPo.IXJihofH4dMd614kv0NLKqLBI3AmTh.', 'Admin'),
('999990002', 'Santiago Rojas Méndez', 'procurador.uno@example.test', '$2y$12$N0tUnQGPTrEiDT0H9NwPo.IXJihofH4dMd614kv0NLKqLBI3AmTh.', 'Procurador'),
('999990003', 'Valentina Herrera Pardo', 'procurador.dos@example.test', '$2y$12$N0tUnQGPTrEiDT0H9NwPo.IXJihofH4dMd614kv0NLKqLBI3AmTh.', 'Procurador');

UPDATE usuario SET nombre = CASE email
    WHEN 'admin.demo@example.test' THEN 'Mariana Torres Cárdenas'
    WHEN 'procurador.uno@example.test' THEN 'Santiago Rojas Méndez'
    WHEN 'procurador.dos@example.test' THEN 'Valentina Herrera Pardo'
    ELSE nombre END,
    password = '$2y$12$N0tUnQGPTrEiDT0H9NwPo.IXJihofH4dMd614kv0NLKqLBI3AmTh.'
WHERE email IN ('admin.demo@example.test', 'procurador.uno@example.test', 'procurador.dos@example.test');

-- Tres clientes que se incluyeron en la primera versión del conjunto de prueba.
UPDATE cliente SET nombre='Andrés Felipe Moreno Gil', direccion='Calle 45 # 18-32, Bogotá', telefono='3005550101' WHERE dni='888880001';
UPDATE cliente SET nombre='Laura Camila Vargas León', direccion='Carrera 23 # 61-14, Bogotá', telefono='3005550102' WHERE dni='888880002';
UPDATE cliente SET nombre='Julián Esteban Castillo Ruiz', direccion='Calle 12 # 8-41, Soacha', telefono='3005550103' WHERE dni='888880003';

INSERT IGNORE INTO cliente (dni, nombre, direccion, telefono) VALUES
('1012345601', 'Camila Andrea Pardo López', 'Calle 127 # 19-42, Bogotá', '3005550104'),
('1012345602', 'Felipe Santiago Ramírez Torres', 'Carrera 7 # 32-18, Bogotá', '3005550105'),
('1012345603', 'Natalia Sofía Méndez Castro', 'Calle 9 # 4-27, Chía', '3005550106'),
('1012345604', 'Daniel Alejandro Cárdenas Ruiz', 'Carrera 15 # 20-63, Medellín', '3005550107'),
('1012345605', 'Isabella Rodríguez Peña', 'Calle 38 # 74-16, Medellín', '3005550108'),
('1012345606', 'Juan David Salazar Gómez', 'Carrera 43A # 1-50, Medellín', '3005550109'),
('1012345607', 'María José Ospina Restrepo', 'Calle 10 # 30-22, Cali', '3005550110'),
('1012345608', 'Sebastián Giraldo Muñoz', 'Carrera 5 # 12-37, Cali', '3005550111'),
('1012345609', 'Paula Fernanda Acosta Díaz', 'Calle 72 # 41-09, Barranquilla', '3005550112'),
('1012345610', 'Nicolás Eduardo Prieto Vargas', 'Carrera 53 # 80-25, Barranquilla', '3005550113'),
('1012345611', 'Valeria Marcela Cifuentes Mora', 'Calle 26 # 13-58, Bucaramanga', '3005550114'),
('1012345612', 'Carlos Andrés Beltrán Ríos', 'Carrera 27 # 45-16, Bucaramanga', '3005550115'),
('1012345613', 'Lucía Fernanda Buitrago Silva', 'Calle 19 # 6-33, Pereira', '3005550116'),
('1012345614', 'Mateo Enrique Quintero Lara', 'Carrera 8 # 23-70, Pereira', '3005550117'),
('1012345615', 'Gabriela Alejandra Nieto Cruz', 'Calle 35 # 22-11, Manizales', '3005550118'),
('1012345616', 'Samuel Esteban Parra Sánchez', 'Carrera 24 # 58-06, Manizales', '3005550119'),
('1012345617', 'Juliana Isabel Bernal Rincón', 'Calle 16 # 10-44, Tunja', '3005550120'),
('1012345618', 'Tomás Ignacio Duarte Rojas', 'Carrera 9 # 27-31, Tunja', '3005550121'),
('1012345619', 'Ana María Velasco Jiménez', 'Calle 5 # 14-28, Popayán', '3005550122'),
('1012345620', 'Miguel Ángel Cabrera Ortiz', 'Carrera 11 # 8-52, Popayán', '3005550123'),
('1012345621', 'Daniela Carolina Suárez Melo', 'Calle 44 # 21-17, Ibagué', '3005550124'),
('1012345622', 'Alejandro José Molina Reyes', 'Carrera 4 # 36-08, Ibagué', '3005550125'),
('1012345623', 'Sara Valentina Castaño Vélez', 'Calle 31 # 17-45, Armenia', '3005550126'),
('1012345624', 'Emilio José Franco Acuña', 'Carrera 14 # 9-62, Armenia', '3005550127'),
('1012345625', 'Manuela Patricia León Campos', 'Calle 20 # 6-19, Villavicencio', '3005550128'),
('1012345626', 'David Mauricio Fajardo Peña', 'Carrera 33 # 38-24, Villavicencio', '3005550129'),
('1012345627', 'Elena Victoria Naranjo Patiño', 'Calle 15 # 25-36, Santa Marta', '3005550130'),
('1012345628', 'Óscar Julián Acuña Herrera', 'Carrera 6 # 22-40, Santa Marta', '3005550131'),
('1012345629', 'Mónica Patricia Lozano Duarte', 'Calle 28 # 16-57, Neiva', '3005550132'),
('1012345630', 'Ricardo Antonio Espitia Calderón', 'Carrera 10 # 31-12, Neiva', '3005550133');

-- 45 expedientes con fechas variadas y estados compatibles con la aplicación.
INSERT IGNORE INTO asunto (num_expediente, fecha_inicio, fecha_archivo, estado, id_cliente)
SELECT x.num_expediente, x.fecha_inicio, x.fecha_archivo, x.estado, c.id_cliente
FROM (
    SELECT 202400001 num_expediente, '2024-01-15' fecha_inicio, '2024-05-20' fecha_archivo, 'Archivado' estado, '1012345601' dni
    UNION ALL SELECT 202400002, '2024-02-02', NULL, 'En Trámite', '1012345602'
    UNION ALL SELECT 202400003, '2024-02-19', '2024-11-08', 'Archivado', '1012345603'
    UNION ALL SELECT 202400004, '2024-03-11', NULL, 'En Trámite', '1012345604'
    UNION ALL SELECT 202400005, '2024-03-27', '2024-08-16', 'Archivado', '1012345605'
    UNION ALL SELECT 202400006, '2024-04-09', NULL, 'En Trámite', '1012345606'
    UNION ALL SELECT 202400007, '2024-05-03', '2025-01-13', 'Archivado', '1012345607'
    UNION ALL SELECT 202400008, '2024-05-21', NULL, 'En Trámite', '1012345608'
    UNION ALL SELECT 202400009, '2024-06-04', '2024-12-02', 'Archivado', '1012345609'
    UNION ALL SELECT 202400010, '2024-06-18', NULL, 'En Trámite', '1012345610'
    UNION ALL SELECT 202400011, '2024-07-01', '2025-02-10', 'Archivado', '1012345611'
    UNION ALL SELECT 202400012, '2024-07-23', NULL, 'En Trámite', '1012345612'
    UNION ALL SELECT 202400013, '2024-08-12', '2025-03-17', 'Archivado', '1012345613'
    UNION ALL SELECT 202400014, '2024-09-05', NULL, 'En Trámite', '1012345614'
    UNION ALL SELECT 202400015, '2024-09-26', '2025-04-21', 'Archivado', '1012345615'
    UNION ALL SELECT 202400016, '2024-10-14', NULL, 'En Trámite', '1012345616'
    UNION ALL SELECT 202400017, '2024-11-06', '2025-05-30', 'Archivado', '1012345617'
    UNION ALL SELECT 202400018, '2024-11-28', NULL, 'En Trámite', '1012345618'
    UNION ALL SELECT 202400019, '2024-12-03', '2025-06-12', 'Archivado', '1012345619'
    UNION ALL SELECT 202400020, '2024-12-16', NULL, 'En Trámite', '1012345620'
    UNION ALL SELECT 202500001, '2025-01-08', NULL, 'En Trámite', '1012345621'
    UNION ALL SELECT 202500002, '2025-01-22', '2025-04-14', 'Archivado', '1012345622'
    UNION ALL SELECT 202500003, '2025-02-05', NULL, 'En Trámite', '1012345623'
    UNION ALL SELECT 202500004, '2025-02-24', '2025-08-01', 'Archivado', '1012345624'
    UNION ALL SELECT 202500005, '2025-03-12', NULL, 'En Trámite', '1012345625'
    UNION ALL SELECT 202500006, '2025-03-28', '2025-09-19', 'Archivado', '1012345626'
    UNION ALL SELECT 202500007, '2025-04-07', NULL, 'En Trámite', '1012345627'
    UNION ALL SELECT 202500008, '2025-04-25', '2025-10-06', 'Archivado', '1012345628'
    UNION ALL SELECT 202500009, '2025-05-14', NULL, 'En Trámite', '1012345629'
    UNION ALL SELECT 202500010, '2025-06-02', '2025-11-21', 'Archivado', '1012345630'
    UNION ALL SELECT 202500011, '2025-06-17', NULL, 'En Trámite', '1012345601'
    UNION ALL SELECT 202500012, '2025-07-03', NULL, 'En Trámite', '1012345602'
    UNION ALL SELECT 202500013, '2025-07-29', '2026-01-15', 'Archivado', '1012345603'
    UNION ALL SELECT 202500014, '2025-08-11', NULL, 'En Trámite', '1012345604'
    UNION ALL SELECT 202500015, '2025-08-26', '2026-02-20', 'Archivado', '1012345605'
    UNION ALL SELECT 202500016, '2025-09-09', NULL, 'En Trámite', '1012345606'
    UNION ALL SELECT 202500017, '2025-09-30', '2026-03-18', 'Archivado', '1012345607'
    UNION ALL SELECT 202500018, '2025-10-13', NULL, 'En Trámite', '1012345608'
    UNION ALL SELECT 202500019, '2025-10-27', NULL, 'En Trámite', '1012345609'
    UNION ALL SELECT 202500020, '2025-11-12', '2026-04-22', 'Archivado', '1012345610'
    UNION ALL SELECT 202500021, '2025-11-28', NULL, 'En Trámite', '1012345611'
    UNION ALL SELECT 202500022, '2025-12-09', NULL, 'En Trámite', '1012345612'
    UNION ALL SELECT 202600001, '2026-01-07', NULL, 'En Trámite', '1012345613'
    UNION ALL SELECT 202600002, '2026-01-26', '2026-05-04', 'Archivado', '1012345614'
    UNION ALL SELECT 202600003, '2026-02-12', NULL, 'En Trámite', '1012345615'
    UNION ALL SELECT 202600004, '2026-03-03', NULL, 'En Trámite', '1012345616'
    UNION ALL SELECT 202600005, '2026-04-17', NULL, 'En Trámite', '1012345617'
) AS x
INNER JOIN cliente c ON c.dni = x.dni;

-- Reparte los expedientes entre los dos procuradores; algunos quedan compartidos.
INSERT IGNORE INTO asunto_procurador (num_expediente, id_usuario)
SELECT a.num_expediente, u.id_usuario
FROM asunto a
CROSS JOIN usuario u
WHERE (a.num_expediente BETWEEN 202400001 AND 202400020
      OR a.num_expediente BETWEEN 202500001 AND 202500022
      OR a.num_expediente BETWEEN 202600001 AND 202600005)
  AND u.email IN ('procurador.uno@example.test', 'procurador.dos@example.test')
  AND (
      MOD(a.num_expediente, 10) IN (0, 5)
      OR (MOD(a.num_expediente, 10) BETWEEN 1 AND 4 AND u.email = 'procurador.uno@example.test')
      OR (MOD(a.num_expediente, 10) BETWEEN 6 AND 9 AND u.email = 'procurador.dos@example.test')
  );