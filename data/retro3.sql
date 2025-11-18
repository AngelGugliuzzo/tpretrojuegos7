-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-11-2025 a las 23:03:29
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
-- Base de datos: `retro3`
--
CREATE DATABASE IF NOT EXISTS `retro3` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `retro3`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`) VALUES
(1, 'accion'),
(2, 'pelea'),
(3, 'aventura');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(10) UNSIGNED NOT NULL,
  `portada` varchar(150) NOT NULL,
  `categoria_id` int(10) UNSIGNED NOT NULL,
  `consola` varchar(300) NOT NULL,
  `titulo` varchar(300) NOT NULL,
  `publicacion` varchar(300) NOT NULL,
  `puntuacion` int(11) NOT NULL,
  `bajada` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `portada`, `categoria_id`, `consola`, `titulo`, `publicacion`, `puntuacion`, `bajada`) VALUES
(1, 'img/accion/contra.jpg', 1, 'Arcade', 'Contra', 'Febrero, 1987', 8, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),
(2, 'img/accion/Metal.jpg', 1, 'Arcade', 'Metal', 'Febrero, 1987', 8, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),
(3, 'img/accion/doom.jpg', 1, 'Nintendo', 'Doom', 'Marzo, 1993', 10, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),
(4, 'img/accion/ninja.jpg', 1, 'Sega', 'Dinja', 'Febrero, 1986', 10, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),
(5, 'img/accion/Castlevania.jpg', 1, 'Nintendo', 'Castlevania', 'Marzo, 1986', 7, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),
(6, 'img/pelea/streetfighter21991.jpg', 2, 'sega', 'Street Fighter', 'Febrero, 1987', 6, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),
(7, 'img/pelea/mortalkombat1992.png', 2, 'Arcade', 'Mortal Kombat', 'Marzo, 1992', 9, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),
(8, 'img/pelea/double dragon.jpeg', 2, 'Sega', 'Double Dragon', 'Febrero, 1987', 8, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),
(9, 'img/pelea/FinalFight1989.png', 2, 'Nintendo', 'Final Fight', 'Febrero, 1989', 7, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),
(10, 'img/pelea/streetsofrage1991.png', 2, 'Arcade', 'Streets of Rage', 'Marzo, 1991', 10, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),
(11, 'img/aventura/don.jpg', 3, 'Arcade', 'Don King Kong', 'Febrero, 1983', 8, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),
(12, 'img/aventura/gost.png', 3, 'Sega', 'Gost Goblings', 'Mazo, 1986', 6, 'Jugás como un caballero (Sir Arthur) que pelea contra demonios y fantasmas para rescatar a una princesa. ¡Muy difícil puna aspiradora para atrapar fantasmas. Divertido y con mucha atmósfera espeluznante.'),
(13, 'img/aventura/hauntedHouse.jpg', 3, 'Nintendo', 'Haunted House', 'Febrero, 1987', 8, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),
(14, 'img/aventura/pacman.jpg', 3, 'Arcade', 'Pacman', 'Diciembre, 1980', 10, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),
(15, 'img/aventura/luigi.jpg', 3, 'Sega', 'Luigi', 'Febrero, 1987', 7, 'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `nombre_usuario` varchar(100) DEFAULT NULL,
  `nombre_completo` varchar(100) DEFAULT NULL,
  `pass` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `email`, `nombre_usuario`, `nombre_completo`, `pass`) VALUES
(1, 'carogarive@gmail.com', 'avatar4', 'Lara Agustina Devoto', 'mujermaravilla'),
(2, 'angelgugliuzzo@gmail.com', 'ironman', 'Angel Gugliuzzo', 'ironman'),
(3, 'laraagustinadevoto22@gmail.com', 'nombreusuario', 'Carolina Rios', 'password'),
(4, 'quipildorprogramacion@gmail.com', 'quipildorprogramacion', 'Paula Estefania Quipildor', 'daria');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_categoria_id` (`categoria_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_productos_categorias` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
