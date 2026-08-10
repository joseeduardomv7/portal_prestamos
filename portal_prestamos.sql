-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-08-2026 a las 22:11:57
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
-- Base de datos: `portal_prestamos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `paterno` varchar(100) NOT NULL,
  `materno` varchar(100) NOT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `telefono` varchar(10) NOT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `ine_frente` varchar(255) DEFAULT NULL,
  `ine_reverso` varchar(255) DEFAULT NULL,
  `comprobante_domicilio` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('activo','inactivo') NOT NULL DEFAULT 'activo',
  `id_grupo` int(11) NOT NULL,
  `genero` enum('masculino','femenino','otro') NOT NULL DEFAULT 'otro'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion`
--

CREATE TABLE `configuracion` (
  `id` int(11) NOT NULL,
  `clave` varchar(100) NOT NULL,
  `valor` decimal(15,2) NOT NULL DEFAULT 0.00,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `configuracion`
--

INSERT INTO `configuracion` (`id`, `clave`, `valor`, `fecha_registro`) VALUES
(1, 'capital_inicial', 500000.00, '2026-07-30 22:56:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `config_intereses`
--

CREATE TABLE `config_intereses` (
  `id` int(11) NOT NULL,
  `monto_minimo` decimal(12,2) NOT NULL,
  `monto_maximo` decimal(12,2) DEFAULT NULL,
  `meses_minimo` int(11) NOT NULL,
  `meses_maximo` int(11) DEFAULT NULL,
  `porcentaje` decimal(5,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `config_intereses`
--

INSERT INTO `config_intereses` (`id`, `monto_minimo`, `monto_maximo`, `meses_minimo`, `meses_maximo`, `porcentaje`, `descripcion`, `activo`, `fecha_creacion`) VALUES
(1, 1000.00, 5000.00, 1, 6, 10.00, 'Préstamos pequeños a corto plazo.', 1, '2026-07-29 00:35:48'),
(2, 5001.00, 20000.00, 3, 12, 15.00, 'Préstamos personales de mediano plazo.', 1, '2026-07-29 00:36:49'),
(3, 20001.00, NULL, 6, NULL, 20.00, 'Préstamos de montos altos y plazo flexible.', 1, '2026-07-29 00:37:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `config_modalidades`
--

CREATE TABLE `config_modalidades` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `dias_intervalo` int(11) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `config_modalidades`
--

INSERT INTO `config_modalidades` (`id`, `nombre`, `dias_intervalo`, `descripcion`, `activo`, `fecha_creacion`) VALUES
(1, 'Semanal', 7, 'El cliente realiza un pago cada 7 días.', 1, '2026-07-29 00:38:19'),
(2, 'Quincenal', 15, 'El cliente realiza un pago cada 15 días.', 1, '2026-07-29 00:38:37'),
(3, 'Mensual', 30, 'El cliente realiza un pago cada 30 días.', 1, '2026-07-29 00:39:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `config_mora`
--

CREATE TABLE `config_mora` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `dias_atraso_minimo` int(11) NOT NULL,
  `dias_atraso_maximo` int(11) DEFAULT NULL,
  `porcentaje_interes` decimal(5,2) NOT NULL DEFAULT 0.00,
  `monto_fijo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `descripcion` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `config_mora`
--

INSERT INTO `config_mora` (`id`, `nombre`, `dias_atraso_minimo`, `dias_atraso_maximo`, `porcentaje_interes`, `monto_fijo`, `descripcion`, `activo`, `fecha_creacion`) VALUES
(1, 'Mora leve', 1, 7, 2.00, 0.00, 'Penalización aplicable durante los primeros 7 días de atraso.', 1, '2026-07-29 00:41:14'),
(2, 'Mora moderada', 8, 30, 5.00, 0.00, 'Penalización para atrasos superiores a una semana.', 1, '2026-07-29 00:41:39'),
(3, 'Mora prolongada', 31, NULL, 0.00, 500.00, 'Cargo fijo por atrasos mayores a 30 días.', 1, '2026-07-29 00:44:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupos`
--

CREATE TABLE `grupos` (
  `id` int(11) NOT NULL,
  `cve_grupo` varchar(20) NOT NULL,
  `paterno` varchar(100) NOT NULL,
  `materno` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notas`
--

CREATE TABLE `notas` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) DEFAULT NULL,
  `prestamo_id` int(11) DEFAULT NULL,
  `usuario_id` int(11) NOT NULL,
  `nota` text NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id` int(11) NOT NULL,
  `prestamo_id` int(11) NOT NULL,
  `monto` decimal(12,2) NOT NULL,
  `monto_pagado` decimal(12,2) DEFAULT NULL,
  `capital_recuperado` decimal(12,2) DEFAULT NULL,
  `monto_mora` decimal(12,2) NOT NULL DEFAULT 0.00,
  `dias_atraso` int(11) NOT NULL DEFAULT 0,
  `fecha` date NOT NULL,
  `fecha_pago_real` datetime DEFAULT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` enum('pendiente','pagado','vencido') NOT NULL DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parentescos`
--

CREATE TABLE `parentescos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `parentescos`
--

INSERT INTO `parentescos` (`id`, `nombre`) VALUES
(6, 'Hermano'),
(3, 'Hijo'),
(1, 'Mama'),
(7, 'Otro'),
(2, 'Papa'),
(4, 'Primo'),
(5, 'Tio');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestamos`
--

CREATE TABLE `prestamos` (
  `id` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `cve_usuario` int(11) NOT NULL,
  `monto_prestado` decimal(12,2) NOT NULL,
  `interes_porcentaje` decimal(5,2) NOT NULL,
  `monto_total` decimal(12,2) NOT NULL,
  `saldo` decimal(12,2) NOT NULL,
  `no_pagos` int(11) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `parentesco_id` int(11) NOT NULL,
  `estado` enum('activo','pagado','vencido') NOT NULL DEFAULT 'activo',
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp(),
  `modalidad_id` int(11) NOT NULL,
  `modalidad` varchar(50) NOT NULL,
  `modalidad_intervalo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `cve_usuario` varchar(30) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `paterno` varchar(50) NOT NULL,
  `materno` varchar(50) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `tipo` enum('admin','empleado') NOT NULL,
  `estado` enum('activo','inactivo') NOT NULL DEFAULT 'activo',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `telefono` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `cve_usuario`, `nombre`, `paterno`, `materno`, `correo`, `contrasena`, `tipo`, `estado`, `fecha_creacion`, `telefono`) VALUES
(1, 'ADMIN-001', 'ADMINISTRADOR', 'SISTEMA', 'ROOT', 'admin@colegiomunoz.com', '$2y$10$aS1jY9JjDmLfPb2i36IzjORdc.jw0dpyvtolvZbz7T8KTwmgXVTxu', 'admin', 'activo', '2026-07-25 23:48:37', '6666666666');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cliente_grupo` (`id_grupo`);

--
-- Indices de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_config_clave` (`clave`);

--
-- Indices de la tabla `config_intereses`
--
ALTER TABLE `config_intereses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_interes_activo` (`activo`);

--
-- Indices de la tabla `config_modalidades`
--
ALTER TABLE `config_modalidades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_modalidad_nombre` (`nombre`);

--
-- Indices de la tabla `config_mora`
--
ALTER TABLE `config_mora`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `grupos`
--
ALTER TABLE `grupos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_grupo` (`cve_grupo`);

--
-- Indices de la tabla `notas`
--
ALTER TABLE `notas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notas_cliente` (`cliente_id`),
  ADD KEY `idx_notas_prestamo` (`prestamo_id`),
  ADD KEY `idx_notas_usuario` (`usuario_id`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pago_prestamo` (`prestamo_id`);

--
-- Indices de la tabla `parentescos`
--
ALTER TABLE `parentescos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_parentesco` (`nombre`);

--
-- Indices de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_prestamo_cliente` (`id_cliente`),
  ADD KEY `idx_prestamo_usuario` (`cve_usuario`),
  ADD KEY `idx_prestamo_modalidad` (`modalidad_id`),
  ADD KEY `idx_prestamo_parentesco` (`parentesco_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_usuario` (`cve_usuario`),
  ADD UNIQUE KEY `uk_correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `config_intereses`
--
ALTER TABLE `config_intereses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `config_modalidades`
--
ALTER TABLE `config_modalidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `config_mora`
--
ALTER TABLE `config_mora`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `grupos`
--
ALTER TABLE `grupos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `notas`
--
ALTER TABLE `notas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `parentescos`
--
ALTER TABLE `parentescos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `fk_cliente_grupo` FOREIGN KEY (`id_grupo`) REFERENCES `grupos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `notas`
--
ALTER TABLE `notas`
  ADD CONSTRAINT `fk_nota_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_nota_prestamo` FOREIGN KEY (`prestamo_id`) REFERENCES `prestamos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_nota_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `fk_pago_prestamo` FOREIGN KEY (`prestamo_id`) REFERENCES `prestamos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD CONSTRAINT `fk_prestamo_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `fk_prestamo_modalidad` FOREIGN KEY (`modalidad_id`) REFERENCES `config_modalidades` (`id`),
  ADD CONSTRAINT `fk_prestamo_parentesco` FOREIGN KEY (`parentesco_id`) REFERENCES `parentescos` (`id`),
  ADD CONSTRAINT `fk_prestamo_usuario` FOREIGN KEY (`cve_usuario`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
