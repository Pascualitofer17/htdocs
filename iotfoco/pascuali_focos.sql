-- Base de datos: `pascuali_focos`

CREATE TABLE `LED_status` (
  `id` int(11) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `LED_status`
--

INSERT INTO `LED_status` (`id`, `status`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1);