-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-10-2024 a las 02:25:27
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sistema_login3`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentos`
--

CREATE TABLE `documentos` (
  `id_doc` int(11) NOT NULL,
  `tipo_legajo_id` int(11) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `tipo_doc_id` int(11) NOT NULL,
  `legajo_id` int(11) NOT NULL,
  `entidad` varchar(255) NOT NULL,
  `archivo` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `legajos`
--

CREATE TABLE `legajos` (
  `id_legajo` int(11) NOT NULL,
  `tipo_legajo_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `legajos`
--

INSERT INTO `legajos` (`id_legajo`, `tipo_legajo_id`, `usuario_id`) VALUES
(1, 1, 10),
(2, 1, 11),
(3, 1, 12),
(4, 1, 13),
(5, 1, 14),
(7, 1, 17),
(8, 1, 18),
(9, 1, 19);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_role` int(11) NOT NULL,
  `role` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_role`, `role`) VALUES
(1, 'profesor'),
(2, 'evaluador'),
(3, 'rectora');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_documentos`
--

CREATE TABLE `tipos_documentos` (
  `id_tipo_doc` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_legajos`
--

CREATE TABLE `tipos_legajos` (
  `id_tipo_legajo` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipos_legajos`
--

INSERT INTO `tipos_legajos` (`id_tipo_legajo`, `nombre`) VALUES
(1, 'Profesorado'),
(2, 'Tecnicatura');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role_id` int(11) DEFAULT 1,
  `legajo_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `password`, `email`, `role_id`, `legajo_id`) VALUES
(10, 'Juan Andreanix', '$2y$10$2TrKQhlHXR43TNVdfjiAduopLOJfe2unShRCjz29Hkj4qweUWAw5G', 'juan@example.com', 1, 1),
(11, 'Juan Otamendi', '$2y$10$EPmbsogvygNA4f6JDhXXp.jcOCv//kB20vTwZ3taK7o7KrZYAjEfK', 'ota@gmail.com', 1, 2),
(12, 'Mario Bros', '$2y$10$GUpnjWp3Ex/.ZXcFKjS3peOovVzoHgAdylnQNQlI7t7559NWn68Py', 'mario@example.com', 1, 3),
(13, 'pelado', '$2y$10$u3eq/dAL6.MUtaKReDWB3.2P0WulmwQuAYsRAoKkfz72kGZFOUT/q', 'pelado@gmail.com', 1, 4),
(14, 'santy', '1234', 'sannty@gmail.com', 1, 5),
(17, 'Pepe Mujica', '$2y$10$SUgwKC7p4XSqbfEt/dxJqeuIEZKhi1FGrQ2.O/HbKF20/5t1RAKW6', 'pepe@gmail.com', 1, 7),
(18, 'juancito', '$2y$10$Tw4gvOg8308yegHOrLP8LOvFV6GncIODX17M9RGsulU8sKq5YPSwO', 'juancito@example.com', 1, 8),
(19, 'john connor', '$2y$10$oIwHCXwWmA3TrfpmNuvi5ucRg2RdQEp13Mh/B2djCgJ3RnoX4hFqa', 'jonh@example.com', 2, 9);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `documentos`
--
ALTER TABLE `documentos`
  ADD PRIMARY KEY (`id_doc`),
  ADD KEY `tipo_legajo_documento_fk` (`tipo_legajo_id`),
  ADD KEY `tipo_doc_documento_fk` (`tipo_doc_id`),
  ADD KEY `legajo_documento_fk` (`legajo_id`);

--
-- Indices de la tabla `legajos`
--
ALTER TABLE `legajos`
  ADD PRIMARY KEY (`id_legajo`),
  ADD KEY `tipo_legajo_legajos_fk` (`tipo_legajo_id`),
  ADD KEY `usuario_legajos_fk` (`usuario_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_role`);

--
-- Indices de la tabla `tipos_documentos`
--
ALTER TABLE `tipos_documentos`
  ADD PRIMARY KEY (`id_tipo_doc`);

--
-- Indices de la tabla `tipos_legajos`
--
ALTER TABLE `tipos_legajos`
  ADD PRIMARY KEY (`id_tipo_legajo`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `role_usuario_fk` (`role_id`),
  ADD KEY `usuario_legajos_fk` (`legajo_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `documentos`
--
ALTER TABLE `documentos`
  MODIFY `id_doc` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `legajos`
--
ALTER TABLE `legajos`
  MODIFY `id_legajo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_role` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipos_documentos`
--
ALTER TABLE `tipos_documentos`
  MODIFY `id_tipo_doc` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tipos_legajos`
--
ALTER TABLE `tipos_legajos`
  MODIFY `id_tipo_legajo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `documentos`
--
ALTER TABLE `documentos`
  ADD CONSTRAINT `legajo_documento_fk` FOREIGN KEY (`legajo_id`) REFERENCES `legajos` (`id_legajo`),
  ADD CONSTRAINT `tipo_doc_documento_fk` FOREIGN KEY (`tipo_doc_id`) REFERENCES `tipos_documentos` (`id_tipo_doc`),
  ADD CONSTRAINT `tipo_legajo_documento_fk` FOREIGN KEY (`tipo_legajo_id`) REFERENCES `tipos_legajos` (`id_tipo_legajo`);

--
-- Filtros para la tabla `legajos`
--
ALTER TABLE `legajos`
  ADD CONSTRAINT `legajo_usuarios_fk` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `tipo_legajo_legajos_fk` FOREIGN KEY (`tipo_legajo_id`) REFERENCES `tipos_legajos` (`id_tipo_legajo`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `role_usuario_fk` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id_role`),
  ADD CONSTRAINT `usuario_legajos_fk` FOREIGN KEY (`legajo_id`) REFERENCES `legajos` (`id_legajo`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
