-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-12-2026 a las 18:25:25
-- Versión del servidor: 10.11.16-MariaDB
-- Versión de PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `proyecto_final`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios`
--

CREATE TABLE `comentarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `comentario` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `comentarios`
--

INSERT INTO `comentarios` (`id`, `nombre`, `comentario`) VALUES
(1, 'Eduardo Ruiz', 'Excelente Kinder\r\n'),
(2, 'Hector Cetina', 'Increible. 100 en la materia.'),
(3, 'Rodrigo Gaxiola', 'Vaya vaya.\r\n'),
(4, 'Mauri Sandoval', 'Ala chaval\r\n'),
(5, 'Elon Musk', 'No te gustaria trabajar connmigo?'),
(6, 'Juan Perez', 'Hola'),
(7, 'Jose Puto', 'Soy gay');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `id_inscripcion` int(10) NOT NULL,
  `nombre_papa` varchar(100) NOT NULL,
  `nombre_mama` varchar(100) NOT NULL,
  `sangre` varchar(20) NOT NULL,
  `turno` varchar(20) NOT NULL,
  `alergias` varchar(100) NOT NULL,
  `nombre_nino` varchar(100) NOT NULL,
  `curp` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`id_inscripcion`, `nombre_papa`, `nombre_mama`, `sangre`, `turno`, `alergias`, `nombre_nino`, `curp`) VALUES
(1, 's', 's', 'A-', 'vespertino', 's', 's', 'curps/20261209222231-3f4e0220acff2edf-Chiquilines_Mockup_Ajustado.pdf'),
(3, 'Sergio Enrique Ruiz Gomez', 'Soemi Careli Lopez Peraza', 'O-', 'matutino', '', 'Eduardo Yahel Ruiz Lopez', 'curps/20261209224157-5590923e10ec708d-Unidad III. Optimización.pdf'),
(4, 'Mauri Sandoval', 'Fernanda Segovia', 'AB+', 'vespertino', 'a la miel', 'Alan Sandoval', 'curps/20261209224528-432ef6593d001381-Unidad IV. Generación de código objeto II (1).pdf');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `maestros`
--

CREATE TABLE `maestros` (
  `id_maestro` int(10) NOT NULL,
  `nombre_maestro` varchar(100) NOT NULL,
  `grupo` varchar(50) NOT NULL,
  `foto` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `maestros`
--

INSERT INTO `maestros` (`id_maestro`, `nombre_maestro`, `grupo`, `foto`) VALUES
(12, 'Eduardo Yahel Ruiz Lopez', 'Primero', 'fotos_maestros/20261210011000-c9170be5b83f2051-WhatsApp Image 2026-12-08 at 1.39.18 PM.jpeg'),
(13, 'Jose Salazar Macgregor', 'Segundo', 'fotos_maestros/20261210011033-ac972b98119d2f4f-Captura de pantalla 2026-11-26 102005.png'),
(14, 'Angel Tapioca Garcia', 'Tercero', 'fotos_maestros/20261210011056-7fe0f012781867d5-Captura de pantalla 2026-11-26 104637.png'),
(15, 'Hector Cetina', 'Primero', 'fotos_maestros/20261210011119-a0187b4b23f03acd-icono-sin-foto.webp');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_user` int(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `rol` varchar(50) NOT NULL,
  `contrasena` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_user`, `nombre`, `usuario`, `rol`, `contrasena`) VALUES
(3, 'Eduardo Yahel Ruiz Lopez', 'admin', 'administrador', 'admin'),
(4, 'admin', 'admin', 'administrador', 'admin'),
(5, 'Hector Cetina', 'HC', 'administrador', 'cetina');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`id_inscripcion`);

--
-- Indices de la tabla `maestros`
--
ALTER TABLE `maestros`
  ADD PRIMARY KEY (`id_maestro`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  MODIFY `id_inscripcion` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `maestros`
--
ALTER TABLE `maestros`
  MODIFY `id_maestro` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_user` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
