-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-10-2025 a las 23:17:01
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `lavadero de motos`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_registrar_lavado` (IN `p_id_moto` INT, IN `p_id_servicio` INT, IN `p_id_empleado` INT, IN `p_fecha` DATE, IN `p_hora` TIME, IN `p_observaciones` TEXT)   BEGIN
    DECLARE v_precio DECIMAL(10,2);
    
    SELECT precio INTO v_precio FROM servicios WHERE id_servicio = p_id_servicio;
    
    INSERT INTO lavados (id_moto, id_servicio, id_empleado, fecha, hora, total, observaciones, estado)
    VALUES (p_id_moto, p_id_servicio, p_id_empleado, p_fecha, p_hora, v_precio, p_observaciones, 'Completado');
    
    SELECT LAST_INSERT_ID() AS id_lavado;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Telefono` varchar(20) NOT NULL,
  `Dirección` varchar(200) DEFAULT NULL,
  `fecha_registro` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `Nombre`, `Telefono`, `Dirección`, `fecha_registro`) VALUES
(1, 'Arcenio Marmol', '3013359390', 'calle 13 #7b', '2025-10-16 16:47:54');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consumo_insumos`
--

CREATE TABLE `consumo_insumos` (
  `id_consumo` int(11) NOT NULL,
  `id_lavado` int(11) NOT NULL,
  `id_insumo` int(11) NOT NULL,
  `cantidad_usada` decimal(10,2) NOT NULL,
  `costo_total` decimal(10,2) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Disparadores `consumo_insumos`
--
DELIMITER $$
CREATE TRIGGER `after_consumo_insert` AFTER INSERT ON `consumo_insumos` FOR EACH ROW UPDATE insumos 
SET cantidad_disponible = cantidad_disponible - NEW.cantidad_usada
WHERE id_insumo = NEW.id_insumo
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `before_consumo_insert` BEFORE INSERT ON `consumo_insumos` FOR EACH ROW SET NEW.costo_total = NEW.cantidad_usada * (SELECT precio_unitario FROM insumos WHERE id_insumo = NEW.id_insumo)
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id_empleado` int(11) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Cedula` varchar(20) NOT NULL,
  `Cargo` varchar(50) NOT NULL,
  `Turno` enum('Mañana','Tarde','Noche') NOT NULL,
  `Telefono` varchar(20) NOT NULL,
  `fecha_contratacion` date NOT NULL,
  `Activo` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id_empleado`, `Nombre`, `Cedula`, `Cargo`, `Turno`, `Telefono`, `fecha_contratacion`, `Activo`) VALUES
(1, 'Juan Pérez', '1234567890', 'Lavador', 'Mañana', '3001234567', '2024-01-15', 0),
(2, 'María González', '0987654321', 'Lavador', 'Tarde', '3009876543', '2024-02-01', 0),
(3, 'Carlos Rodríguez', '1122334455', 'Supervisor', 'Mañana', '3005551234', '2024-01-10', 0);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `historial de clientes`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `historial de clientes` (
`cliente` varchar(100)
,`telefono` varchar(20)
,`placa` varchar(10)
,`marca` varchar(50)
,`modelo` varchar(50)
,`nombre_servicio` varchar(50)
,`fecha` date
,`hora` time
,`total` decimal(10,2)
,`empleado` varchar(100)
,`estado` enum('Pendiente','En proceso','Completado','Cancelado')
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `ingresos diarios`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `ingresos diarios` (
`cliente` varchar(100)
,`telefono` varchar(20)
,`placa` varchar(10)
,`marca` varchar(50)
,`modelo` varchar(50)
,`nombre_servicio` varchar(50)
,`fecha` date
,`hora` time
,`total` decimal(10,2)
,`empleado` varchar(100)
,`estado` enum('Pendiente','En proceso','Completado','Cancelado')
);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `insumos`
--

CREATE TABLE `insumos` (
  `id_insumo` int(11) NOT NULL,
  `nombre_insumo` varchar(100) NOT NULL,
  `cantidad_disponible` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unidad_medida` varchar(20) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `stock_minimo` decimal(10,2) DEFAULT 0.00,
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `insumos`
--

INSERT INTO `insumos` (`id_insumo`, `nombre_insumo`, `cantidad_disponible`, `unidad_medida`, `precio_unitario`, `stock_minimo`, `fecha_actualizacion`) VALUES
(1, 'Jabón para motos', 50.00, 'litros', 8000.00, 10.00, '2025-10-15 21:29:19'),
(2, 'Cera líquida', 30.00, 'litros', 15000.00, 5.00, '2025-10-15 21:29:19'),
(3, 'Paños de microfibra', 100.00, 'unidades', 3000.00, 20.00, '2025-10-15 21:29:19'),
(4, 'Desengrasante', 25.00, 'litros', 12000.00, 5.00, '2025-10-15 21:29:19'),
(5, 'Limpiador de llantas', 20.00, 'litros', 10000.00, 5.00, '2025-10-15 21:29:19'),
(6, 'Esponjas', 80.00, 'unidades', 2000.00, 15.00, '2025-10-15 21:29:19'),
(7, 'Abrillantador', 15.00, 'litros', 18000.00, 3.00, '2025-10-15 21:29:19');

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `insumos bajo stock`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `insumos bajo stock` (
`cliente` varchar(100)
,`telefono` varchar(20)
,`placa` varchar(10)
,`marca` varchar(50)
,`modelo` varchar(50)
,`nombre_servicio` varchar(50)
,`fecha` date
,`hora` time
,`total` decimal(10,2)
,`empleado` varchar(100)
,`estado` enum('Pendiente','En proceso','Completado','Cancelado')
);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lavados`
--

CREATE TABLE `lavados` (
  `id_lavado` int(11) NOT NULL,
  `id_moto` int(11) NOT NULL,
  `id_servicio` int(11) NOT NULL,
  `id_empleado` int(11) NOT NULL,
  `Fecha` date NOT NULL,
  `Hora` time NOT NULL,
  `Total` decimal(10,2) NOT NULL,
  `Observaciones` text DEFAULT NULL,
  `Estado` enum('Pendiente','En proceso','Completado','Cancelado') DEFAULT 'Pendiente',
  `fecha_registro` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `motos`
--

CREATE TABLE `motos` (
  `id_moto` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `Placa` varchar(10) NOT NULL,
  `Marca` varchar(50) NOT NULL,
  `Modelo` varchar(50) DEFAULT NULL,
  `Color` varchar(30) DEFAULT NULL,
  `fecha_registro` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `motos`
--

INSERT INTO `motos` (`id_moto`, `id_cliente`, `Placa`, `Marca`, `Modelo`, `Color`, `fecha_registro`) VALUES
(1, 1, 'ABC123', 'Yamaha', 'FZ-16', 'Azul', '2025-10-15 21:32:57'),
(2, 2, 'XYZ789', 'Honda', 'CB190R', 'Roja', '2025-10-15 21:32:57'),
(3, 3, 'DEF456', 'Suzuki', 'GN125', 'Negra', '2025-10-15 21:32:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id_servicio` int(11) NOT NULL,
  `nombre_servicio` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `duracion_minutos` int(11) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id_servicio`, `nombre_servicio`, `descripcion`, `precio`, `duracion_minutos`, `activo`) VALUES
(1, 'Lavado Básico', 'Lavado exterior con agua y jabón', 15000.00, 20, 1),
(2, 'Lavado Completo', 'Lavado exterior e interior, incluye secado', 25000.00, 35, 1),
(3, 'Lavado + Encerado', 'Lavado completo más aplicación de cera protectora', 40000.00, 50, 1),
(4, 'Lavado Premium', 'Lavado completo, encerado, limpieza de motor y llantas', 60000.00, 70, 1),
(5, 'Solo Encerado', 'Aplicación de cera protectora sin lavado', 20000.00, 25, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `turnos`
--

CREATE TABLE `turnos` (
  `id_turno` int(11) NOT NULL,
  `id_empleado` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora_entrada` time NOT NULL,
  `hora_salida` time DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura para la vista `historial de clientes`
--
DROP TABLE IF EXISTS `historial de clientes`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `historial de clientes`  AS SELECT `c`.`Nombre` AS `cliente`, `c`.`Telefono` AS `telefono`, `m`.`Placa` AS `placa`, `m`.`Marca` AS `marca`, `m`.`Modelo` AS `modelo`, `s`.`nombre_servicio` AS `nombre_servicio`, `l`.`Fecha` AS `fecha`, `l`.`Hora` AS `hora`, `l`.`Total` AS `total`, `e`.`Nombre` AS `empleado`, `l`.`Estado` AS `estado` FROM ((((`lavados` `l` join `motos` `m` on(`l`.`id_moto` = `m`.`id_moto`)) join `clientes` `c` on(`m`.`id_cliente` = `c`.`id_cliente`)) join `servicios` `s` on(`l`.`id_servicio` = `s`.`id_servicio`)) join `empleados` `e` on(`l`.`id_empleado` = `e`.`id_empleado`)) ORDER BY `l`.`Fecha` DESC, `l`.`Hora` DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `ingresos diarios`
--
DROP TABLE IF EXISTS `ingresos diarios`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `ingresos diarios`  AS SELECT `c`.`Nombre` AS `cliente`, `c`.`Telefono` AS `telefono`, `m`.`Placa` AS `placa`, `m`.`Marca` AS `marca`, `m`.`Modelo` AS `modelo`, `s`.`nombre_servicio` AS `nombre_servicio`, `l`.`Fecha` AS `fecha`, `l`.`Hora` AS `hora`, `l`.`Total` AS `total`, `e`.`Nombre` AS `empleado`, `l`.`Estado` AS `estado` FROM ((((`lavados` `l` join `motos` `m` on(`l`.`id_moto` = `m`.`id_moto`)) join `clientes` `c` on(`m`.`id_cliente` = `c`.`id_cliente`)) join `servicios` `s` on(`l`.`id_servicio` = `s`.`id_servicio`)) join `empleados` `e` on(`l`.`id_empleado` = `e`.`id_empleado`)) ORDER BY `l`.`Fecha` DESC, `l`.`Hora` DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `insumos bajo stock`
--
DROP TABLE IF EXISTS `insumos bajo stock`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `insumos bajo stock`  AS SELECT `c`.`Nombre` AS `cliente`, `c`.`Telefono` AS `telefono`, `m`.`Placa` AS `placa`, `m`.`Marca` AS `marca`, `m`.`Modelo` AS `modelo`, `s`.`nombre_servicio` AS `nombre_servicio`, `l`.`Fecha` AS `fecha`, `l`.`Hora` AS `hora`, `l`.`Total` AS `total`, `e`.`Nombre` AS `empleado`, `l`.`Estado` AS `estado` FROM ((((`lavados` `l` join `motos` `m` on(`l`.`id_moto` = `m`.`id_moto`)) join `clientes` `c` on(`m`.`id_cliente` = `c`.`id_cliente`)) join `servicios` `s` on(`l`.`id_servicio` = `s`.`id_servicio`)) join `empleados` `e` on(`l`.`id_empleado` = `e`.`id_empleado`)) ORDER BY `l`.`Fecha` DESC, `l`.`Hora` DESC ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `Telefono` (`Telefono`);

--
-- Indices de la tabla `consumo_insumos`
--
ALTER TABLE `consumo_insumos`
  ADD PRIMARY KEY (`id_consumo`),
  ADD KEY `idx_lavado` (`id_lavado`),
  ADD KEY `idx_insumo` (`id_insumo`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id_empleado`),
  ADD UNIQUE KEY `Cedula` (`Cedula`),
  ADD UNIQUE KEY `Cedula_2` (`Cedula`);

--
-- Indices de la tabla `insumos`
--
ALTER TABLE `insumos`
  ADD PRIMARY KEY (`id_insumo`),
  ADD KEY `idx_nombre` (`nombre_insumo`);

--
-- Indices de la tabla `lavados`
--
ALTER TABLE `lavados`
  ADD PRIMARY KEY (`id_lavado`),
  ADD KEY `id_moto` (`id_moto`),
  ADD KEY `id_servicio` (`id_servicio`),
  ADD KEY `id_empleado` (`id_empleado`);

--
-- Indices de la tabla `motos`
--
ALTER TABLE `motos`
  ADD PRIMARY KEY (`id_moto`),
  ADD UNIQUE KEY `Placa` (`Placa`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id_servicio`),
  ADD UNIQUE KEY `nombre_servicio` (`nombre_servicio`);

--
-- Indices de la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD PRIMARY KEY (`id_turno`),
  ADD KEY `idx_empleado_fecha` (`id_empleado`,`fecha`),
  ADD KEY `idx_fecha` (`fecha`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `consumo_insumos`
--
ALTER TABLE `consumo_insumos`
  MODIFY `id_consumo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id_empleado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `insumos`
--
ALTER TABLE `insumos`
  MODIFY `id_insumo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `lavados`
--
ALTER TABLE `lavados`
  MODIFY `id_lavado` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `motos`
--
ALTER TABLE `motos`
  MODIFY `id_moto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `turnos`
--
ALTER TABLE `turnos`
  MODIFY `id_turno` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `consumo_insumos`
--
ALTER TABLE `consumo_insumos`
  ADD CONSTRAINT `consumo_insumos_ibfk_1` FOREIGN KEY (`id_lavado`) REFERENCES `lavados` (`id_lavado`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `consumo_insumos_ibfk_2` FOREIGN KEY (`id_insumo`) REFERENCES `insumos` (`id_insumo`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD CONSTRAINT `turnos_ibfk_1` FOREIGN KEY (`id_empleado`) REFERENCES `empleados` (`id_empleado`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
