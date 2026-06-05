-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-05-2026 a las 13:24:56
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
-- Base de datos: `sistematutoria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alertas_ia`
--

CREATE TABLE `alertas_ia` (
  `alerta_id` int(11) NOT NULL,
  `estudiante_id` int(11) DEFAULT NULL,
  `nivel_riesgo` enum('Bajo','Medio','Alto','Crítico') DEFAULT NULL,
  `descripcion_riesgo` text DEFAULT NULL,
  `sugerencia_accion` text DEFAULT NULL,
  `fecha_generacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `leida_por_maestro` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignaturas`
--

CREATE TABLE `asignaturas` (
  `asignatura_id` int(11) NOT NULL,
  `nombre_asignatura` varchar(100) NOT NULL,
  `codigo_asignatura` varchar(20) NOT NULL,
  `creditos` int(11) NOT NULL,
  `estado` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencia_detail`
--

CREATE TABLE `asistencia_detail` (
  `asistencia_detalle_id` int(11) NOT NULL,
  `estudiante_id` int(11) DEFAULT NULL,
  `curso_id` int(11) DEFAULT NULL,
  `fecha_falta` date NOT NULL,
  `justificada` tinyint(1) DEFAULT 0,
  `observacion` text DEFAULT NULL,
  `soporte_excusa_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cursos`
--

CREATE TABLE `cursos` (
  `curso_id` int(11) NOT NULL,
  `asignatura_id` int(11) DEFAULT NULL,
  `periodo_id` int(11) DEFAULT NULL,
  `maestro_id` int(11) DEFAULT NULL,
  `grupo` varchar(10) DEFAULT NULL,
  `estado` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_curso`
--

CREATE TABLE `detalle_curso` (
  `detalle_curso_id` int(11) NOT NULL,
  `estudiante_id` int(11) DEFAULT NULL,
  `curso_id` int(11) DEFAULT NULL,
  `fecha_inscripcion` date NOT NULL,
  `descripcion_actividad` varchar(100) DEFAULT NULL,
  `valor_nota` decimal(4,2) NOT NULL,
  `porcentaje_peso` decimal(5,2) NOT NULL,
  `promedio_final` decimal(4,2) DEFAULT 0.00,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `creado_por` int(11) DEFAULT NULL,
  `fecha_modificacion` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiantes`
--

CREATE TABLE `estudiantes` (
  `estudiante_id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `codigo_estudiantil` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `estado_academico` enum('Activo','Riesgo','Prueba','Inactivo') DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estudiantes`
--

INSERT INTO `estudiantes` (`estudiante_id`, `usuario_id`, `codigo_estudiantil`, `nombre`, `apellido`, `fecha_nacimiento`, `estado_academico`) VALUES
(1, 3, 'EST-2026-01', 'George', 'Palacios', '2004-07-09', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `maestros`
--

CREATE TABLE `maestros` (
  `maestro_id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `documento_identidad` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `especialidad` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `maestros`
--

INSERT INTO `maestros` (`maestro_id`, `usuario_id`, `documento_identidad`, `nombre`, `apellido`, `especialidad`) VALUES
(1, 2, '1040200300', 'Carlos', 'Mendoza', 'Sistemas e Inteligencia Artificial');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfil_evolutivo_ia`
--

CREATE TABLE `perfil_evolutivo_ia` (
  `perfil_id` int(11) NOT NULL,
  `estudiante_id` int(11) DEFAULT NULL,
  `resumen_evolutivo` text DEFAULT NULL,
  `puntos_fuertes` text DEFAULT NULL,
  `puntos_debiles` text DEFAULT NULL,
  `fecha_analisis` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `periodos_academicos`
--

CREATE TABLE `periodos_academicos` (
  `periodo_id` int(11) NOT NULL,
  `nombre_periodo` varchar(20) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_administrativo`
--

CREATE TABLE `personal_administrativo` (
  `empleado_id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `documento_identidad` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `personal_administrativo`
--

INSERT INTO `personal_administrativo` (`empleado_id`, `usuario_id`, `documento_identidad`, `nombre`, `apellido`) VALUES
(1, 4, '43210987', 'Ana', 'Gómez');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recomendaciones_ia`
--

CREATE TABLE `recomendaciones_ia` (
  `recomendacion_id` int(11) NOT NULL,
  `estudiante_id` int(11) DEFAULT NULL,
  `tipo_recurso` enum('Video','Lectura','Ejercicio','Tutoria') DEFAULT NULL,
  `titulo_recurso` varchar(200) DEFAULT NULL,
  `url_recurso` varchar(255) DEFAULT NULL,
  `fecha_sugerencia` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `rol_id` int(11) NOT NULL,
  `nombre_rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`rol_id`, `nombre_rol`) VALUES
(1, 'Admin'),
(4, 'Empleado'),
(3, 'Estudiante'),
(2, 'Maestro');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `usuario_id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol_id` int(11) DEFAULT NULL,
  `estado` int(11) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto_perfil_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`usuario_id`, `email`, `password_hash`, `rol_id`, `estado`, `fecha_creacion`, `foto_perfil_url`) VALUES
(1, 'admin@tutor.edu.co', '$2y$10$7R08F7Jm7XyK8V6pB4bHKeK0zYfZD6H8XwJ9K2L3M4N5O6P7Q8R9S', 1, 1, '2026-05-20 11:12:54', NULL),
(2, 'maestro@tutor.edu.co', '$2y$10$7R08F7Jm7XyK8V6pB4bHKeK0zYfZD6H8XwJ9K2L3M4N5O6P7Q8R9S', 2, 1, '2026-05-20 11:12:54', NULL),
(3, 'estudiante@tutor.edu.co', '$2y$10$7R08F7Jm7XyK8V6pB4bHKeK0zYfZD6H8XwJ9K2L3M4N5O6P7Q8R9S', 3, 1, '2026-05-20 11:12:54', NULL),
(4, 'empleado@tutor.edu.co', '$2y$10$7R08F7Jm7XyK8V6pB4bHKeK0zYfZD6H8XwJ9K2L3M4N5O6P7Q8R9S', 4, 1, '2026-05-20 11:12:54', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alertas_ia`
--
ALTER TABLE `alertas_ia`
  ADD PRIMARY KEY (`alerta_id`),
  ADD KEY `estudiante_id` (`estudiante_id`);

--
-- Indices de la tabla `asignaturas`
--
ALTER TABLE `asignaturas`
  ADD PRIMARY KEY (`asignatura_id`),
  ADD UNIQUE KEY `codigo_asignatura` (`codigo_asignatura`);

--
-- Indices de la tabla `asistencia_detail`
--
ALTER TABLE `asistencia_detail`
  ADD PRIMARY KEY (`asistencia_detalle_id`),
  ADD KEY `estudiante_id` (`estudiante_id`),
  ADD KEY `curso_id` (`curso_id`);

--
-- Indices de la tabla `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`curso_id`),
  ADD KEY `asignatura_id` (`asignatura_id`),
  ADD KEY `periodo_id` (`periodo_id`),
  ADD KEY `maestro_id` (`maestro_id`);

--
-- Indices de la tabla `detalle_curso`
--
ALTER TABLE `detalle_curso`
  ADD PRIMARY KEY (`detalle_curso_id`),
  ADD KEY `estudiante_id` (`estudiante_id`),
  ADD KEY `curso_id` (`curso_id`);

--
-- Indices de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD PRIMARY KEY (`estudiante_id`),
  ADD UNIQUE KEY `codigo_estudiantil` (`codigo_estudiantil`),
  ADD UNIQUE KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `maestros`
--
ALTER TABLE `maestros`
  ADD PRIMARY KEY (`maestro_id`),
  ADD UNIQUE KEY `documento_identidad` (`documento_identidad`),
  ADD UNIQUE KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `perfil_evolutivo_ia`
--
ALTER TABLE `perfil_evolutivo_ia`
  ADD PRIMARY KEY (`perfil_id`),
  ADD KEY `estudiante_id` (`estudiante_id`);

--
-- Indices de la tabla `periodos_academicos`
--
ALTER TABLE `periodos_academicos`
  ADD PRIMARY KEY (`periodo_id`);

--
-- Indices de la tabla `personal_administrativo`
--
ALTER TABLE `personal_administrativo`
  ADD PRIMARY KEY (`empleado_id`),
  ADD UNIQUE KEY `documento_identidad` (`documento_identidad`),
  ADD UNIQUE KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `recomendaciones_ia`
--
ALTER TABLE `recomendaciones_ia`
  ADD PRIMARY KEY (`recomendacion_id`),
  ADD KEY `estudiante_id` (`estudiante_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`rol_id`),
  ADD UNIQUE KEY `nombre_rol` (`nombre_rol`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`usuario_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `rol_id` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alertas_ia`
--
ALTER TABLE `alertas_ia`
  MODIFY `alerta_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asignaturas`
--
ALTER TABLE `asignaturas`
  MODIFY `asignatura_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencia_detail`
--
ALTER TABLE `asistencia_detail`
  MODIFY `asistencia_detalle_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cursos`
--
ALTER TABLE `cursos`
  MODIFY `curso_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `detalle_curso`
--
ALTER TABLE `detalle_curso`
  MODIFY `detalle_curso_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  MODIFY `estudiante_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `maestros`
--
ALTER TABLE `maestros`
  MODIFY `maestro_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `perfil_evolutivo_ia`
--
ALTER TABLE `perfil_evolutivo_ia`
  MODIFY `perfil_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `periodos_academicos`
--
ALTER TABLE `periodos_academicos`
  MODIFY `periodo_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `personal_administrativo`
--
ALTER TABLE `personal_administrativo`
  MODIFY `empleado_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `recomendaciones_ia`
--
ALTER TABLE `recomendaciones_ia`
  MODIFY `recomendacion_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `rol_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `usuario_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alertas_ia`
--
ALTER TABLE `alertas_ia`
  ADD CONSTRAINT `alertas_ia_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`estudiante_id`);

--
-- Filtros para la tabla `asistencia_detail`
--
ALTER TABLE `asistencia_detail`
  ADD CONSTRAINT `asistencia_detail_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`estudiante_id`),
  ADD CONSTRAINT `asistencia_detail_ibfk_2` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`curso_id`);

--
-- Filtros para la tabla `cursos`
--
ALTER TABLE `cursos`
  ADD CONSTRAINT `cursos_ibfk_1` FOREIGN KEY (`asignatura_id`) REFERENCES `asignaturas` (`asignatura_id`),
  ADD CONSTRAINT `cursos_ibfk_2` FOREIGN KEY (`periodo_id`) REFERENCES `periodos_academicos` (`periodo_id`),
  ADD CONSTRAINT `cursos_ibfk_3` FOREIGN KEY (`maestro_id`) REFERENCES `maestros` (`maestro_id`);

--
-- Filtros para la tabla `detalle_curso`
--
ALTER TABLE `detalle_curso`
  ADD CONSTRAINT `detalle_curso_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`estudiante_id`),
  ADD CONSTRAINT `detalle_curso_ibfk_2` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`curso_id`);

--
-- Filtros para la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD CONSTRAINT `estudiantes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `maestros`
--
ALTER TABLE `maestros`
  ADD CONSTRAINT `maestros_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `perfil_evolutivo_ia`
--
ALTER TABLE `perfil_evolutivo_ia`
  ADD CONSTRAINT `perfil_evolutivo_ia_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`estudiante_id`);

--
-- Filtros para la tabla `personal_administrativo`
--
ALTER TABLE `personal_administrativo`
  ADD CONSTRAINT `personal_administrativo_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `recomendaciones_ia`
--
ALTER TABLE `recomendaciones_ia`
  ADD CONSTRAINT `recomendaciones_ia_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`estudiante_id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`rol_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
