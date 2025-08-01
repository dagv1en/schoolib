-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Мар 18 2025 г., 21:08
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `peerlearning`
--

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `education` varchar(255) NOT NULL,
  `skills` text NOT NULL,
  `desired_skills` text NOT NULL,
  `status` varchar(50) DEFAULT 'В обработке',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `fullname`, `city`, `phone`, `education`, `skills`, `desired_skills`, `status`, `created_at`) VALUES
(1, 'ййй', 'ййй', 'ййй', 'ййй', 'ййй', 'ййй', 'В обработке', '2025-03-17 20:56:58'),
(2, 'qqq', 'qqq', 'qqq', 'qqq', 'qqq', 'qqq', 'В обработке', '2025-03-17 20:59:26'),
(3, 'ййй', 'ййй', 'ййй', 'ййй', 'ййй', 'ййй', 'В обработке', '2025-03-17 21:04:07'),
(4, 'ййй', 'ййй', 'ййй', 'ййй', 'ййй', 'ййй', 'В обработке', '2025-03-18 07:24:56'),
(5, 'ййй', 'ййй', 'ййй', 'ййй', 'ййй', 'ййй', 'В обработке', '2025-03-18 07:26:14'),
(6, 'йййй', 'ййй', 'ййй', 'ййй', 'ййй', 'ййй', 'В обработке', '2025-03-18 07:48:17'),
(7, '111', '111', '111', '111', '111', '111', 'В обработке', '2025-03-18 08:13:07'),
(8, 'ййй', 'ййй', 'ййй', 'йййй', 'ййй', 'ййй', 'В обработке', '2025-03-18 11:44:11'),
(9, 'qqq', 'qqq', 'qqq', 'qqq', 'qqq', 'qqq', 'В обработке', '2025-03-18 11:52:57'),
(10, 'qqq', 'qqq', 'qqq', 'qqq', 'qqq', 'qqq', 'В обработке', '2025-03-18 12:24:18');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
