-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 27-11-2026 a las 19:07:06
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `appsalon`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `usuarioId` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id`, `fecha`, `hora`, `usuarioId`, `created_at`, `updated_at`) VALUES
(3, '2026-10-31', '17:00:00', 3, '2026-10-31 06:23:37', '2026-10-31 06:23:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas_servicios`
--

CREATE TABLE `citas_servicios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `citaId` bigint(20) UNSIGNED NOT NULL,
  `servicioId` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `citas_servicios`
--

INSERT INTO `citas_servicios` (`id`, `citaId`, `servicioId`, `created_at`, `updated_at`) VALUES
(5, 3, 2, '2026-10-31 06:23:37', '2026-10-31 06:23:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dias_bloqueados`
--

CREATE TABLE `dias_bloqueados` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `motivo` varchar(120) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios`
--

CREATE TABLE `horarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `dia_semana` tinyint(3) UNSIGNED NOT NULL,
  `abierto` tinyint(1) NOT NULL DEFAULT 1,
  `apertura` time NOT NULL DEFAULT '09:00:00',
  `cierre` time NOT NULL DEFAULT '18:00:00',
  `pausa_inicio` time DEFAULT NULL,
  `pausa_fin` time DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `horarios`
--

INSERT INTO `horarios` (`id`, `dia_semana`, `abierto`, `apertura`, `cierre`, `pausa_inicio`, `pausa_fin`, `created_at`, `updated_at`) VALUES
(1, 0, 0, '09:00:00', '18:00:00', '13:00:00', '14:00:00', '2026-11-26 23:07:24', '2026-11-26 23:07:24'),
(2, 1, 1, '09:00:00', '18:00:00', '13:00:00', '14:00:00', '2026-11-26 23:07:24', '2026-11-26 23:07:24'),
(3, 2, 1, '09:00:00', '18:00:00', '13:00:00', '14:00:00', '2026-11-26 23:07:24', '2026-11-26 23:07:24'),
(4, 3, 1, '09:00:00', '18:00:00', '13:00:00', '14:00:00', '2026-11-26 23:07:24', '2026-11-26 23:07:24'),
(5, 4, 1, '09:00:00', '18:00:00', '13:00:00', '14:00:00', '2026-11-26 23:07:24', '2026-11-26 23:07:24'),
(6, 5, 1, '09:00:00', '18:00:00', '13:00:00', '14:00:00', '2026-11-26 23:07:24', '2026-11-26 23:07:24'),
(7, 6, 1, '09:00:00', '18:00:00', '13:00:00', '14:00:00', '2026-11-26 23:07:24', '2026-11-26 23:07:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '2024_01_01_000000_add_role_to_users_table', 1),
(3, '2024_01_01_000001_create_servicios_table', 1),
(4, '0001_01_01_000001_create_cache_table', 2),
(5, '2024_01_02_000001_create_citas_table', 3),
(6, '2024_01_02_000002_create_citas_servicios_table', 3),
(7, '2026_11_21_002847_create_personal_access_tokens_table', 4),
(8, '2026_11_25_000001_agregar_activo_a_users', 5),
(9, '2026_11_25_050819_create_personal_access_tokens_table', 6),
(10, '2026_11_26_000001_crear_horarios_y_dias_bloqueados', 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `precio` decimal(6,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `duracion` int(11) NOT NULL DEFAULT 60,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id`, `nombre`, `precio`, `descripcion`, `duracion`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'Corte de Cabello Mujer', 35.00, NULL, 60, 1, '2026-10-20 03:52:49', '2026-10-20 03:52:49'),
(2, 'Corte de Cabello Hombre', 50.00, NULL, 45, 1, '2026-10-20 03:52:49', '2026-10-31 06:25:18'),
(3, 'Tinte Completo', 80.00, NULL, 120, 1, '2026-10-20 03:52:49', '2026-10-20 03:52:49'),
(6, 'Barba y Perfilado', 20.00, NULL, 30, 1, '2026-11-14 05:12:36', '2026-11-14 05:12:36'),
(7, 'Peinado', 40.00, NULL, 45, 1, '2026-11-14 05:12:36', '2026-11-14 05:12:36'),
(8, 'Manicure', 25.00, NULL, 40, 1, '2026-11-14 05:12:36', '2026-11-14 05:12:36'),
(9, 'Tratamiento Capilar', 60.00, NULL, 60, 1, '2026-11-14 05:12:36', '2026-11-14 05:12:36'),
(10, 'Lavado y Secado', 15.00, NULL, 30, 1, '2026-11-14 05:12:36', '2026-11-14 05:12:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('fiSPjETuyf0SY90tKvH4PE7UOypLRWosQuvvST11', 3, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.0 Safari/605.1.15', 'eyJfdG9rZW4iOiJncHBOa2dLZndoamo0WTVqYnpSWEcxeVFkRnVTM3ViMWdaYk1oaWE0IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2NpdGFzXC9ob3Jhcz9mZWNoYT0yMDI2LTExLTI3Iiwicm91dGUiOiJjaXRhcy5ob3JhcyJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MywicGFzc3dvcmRfaGFzaF93ZWIiOiI0NjcwOWNiYjBhYzFjYTUwYTZhN2E3ZTdhNWFhMDIwMTU5MGE4MzI3ZWFlNjU4ODdhM2Y0M2JkZTk1MmYwZWYzIn0=', 1795738799);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'cliente',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `telefono` varchar(15) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `activo`, `telefono`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'admin@appsalon.com', 'admin', 1, NULL, NULL, '$2y$12$smUllboGJe103mo3oY4s1Ox9X/2akJssWluz247f4sKiaHovqLbSG', NULL, '2026-10-20 03:52:49', '2026-10-20 03:52:49'),
(2, 'Cliente Feliz', 'cliente@appsalon.com', 'cliente', 1, NULL, NULL, '$2y$12$HIO1cUmUiec7PnuEFYbTeuZBAu2E4HmIHplKsYB1iymtR9oC2VU1S', NULL, '2026-10-20 03:52:49', '2026-10-20 03:52:49'),
(3, 'jose', 'nocxd207@gmail.com', 'cliente', 1, NULL, NULL, '$2y$12$vf.OJw2o9oTpYO9wkXLQe.C.okVirYrWkCpoxpGOAeUjAuczhzhVu', 'YRPUQvg9o3HYnbD7sxdpEY4jGxz701Yhz7JReve2saZZ4WGT6CNUWWUeqoP9', '2026-10-20 03:59:09', '2026-10-20 03:59:09');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `citas_usuarioid_foreign` (`usuarioId`),
  ADD KEY `citas_fecha_hora_index` (`fecha`,`hora`);

--
-- Indices de la tabla `citas_servicios`
--
ALTER TABLE `citas_servicios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `citas_servicios_citaid_servicioid_unique` (`citaId`,`servicioId`),
  ADD KEY `citas_servicios_servicioid_foreign` (`servicioId`);

--
-- Indices de la tabla `dias_bloqueados`
--
ALTER TABLE `dias_bloqueados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dias_bloqueados_fecha_unique` (`fecha`);

--
-- Indices de la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `horarios_dia_semana_unique` (`dia_semana`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `citas_servicios`
--
ALTER TABLE `citas_servicios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `dias_bloqueados`
--
ALTER TABLE `dias_bloqueados`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `horarios`
--
ALTER TABLE `horarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `citas_usuarioid_foreign` FOREIGN KEY (`usuarioId`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `citas_servicios`
--
ALTER TABLE `citas_servicios`
  ADD CONSTRAINT `citas_servicios_citaid_foreign` FOREIGN KEY (`citaId`) REFERENCES `citas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `citas_servicios_servicioid_foreign` FOREIGN KEY (`servicioId`) REFERENCES `servicios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
