-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Июл 26 2026 г., 13:08
-- Версия сервера: 8.0.46-0ubuntu0.22.04.3
-- Версия PHP: 8.3.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `db_mockprxby`
--

-- --------------------------------------------------------

--
-- Структура таблицы `purchases`
--

CREATE TABLE `purchases` (
  `id` int NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `purchased_at` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Дамп данных таблицы `purchases`
--

INSERT INTO `purchases` (`id`, `item_name`, `amount`, `purchased_at`) VALUES
(1, 'Bread', 1.20, '2025-11-01'),
(2, 'Milk', 2.50, '2025-11-01'),
(3, 'Cheese', 4.80, '2025-11-01'),
(4, 'Apples', 3.10, '2025-11-01'),
(5, 'Meat', 7.90, '2025-11-01'),
(6, 'Coffee', 5.50, '2025-11-02'),
(7, 'Tea', 2.30, '2025-11-02'),
(8, 'Chocolate', 3.75, '2025-11-02'),
(9, 'Flour', 1.80, '2025-11-02'),
(10, 'Rice', 2.10, '2025-11-02'),
(11, 'Sugar', 2.60, '2025-11-03'),
(12, 'Salt', 0.90, '2025-11-03'),
(13, 'Butter', 3.40, '2025-11-03'),
(14, 'Chicken', 6.80, '2025-11-03'),
(15, 'Cookies', 2.20, '2025-11-03'),
(16, 'Yogurt', 1.50, '2025-11-04'),
(17, 'Kefir', 1.70, '2025-11-04'),
(18, 'Bananas', 2.90, '2025-11-04'),
(19, 'Oranges', 3.30, '2025-11-04'),
(20, 'Pears', 3.00, '2025-11-04'),
(21, 'Tuna', 4.60, '2025-11-05'),
(22, 'Sardines', 3.90, '2025-11-05'),
(23, 'Pasta', 2.40, '2025-11-05'),
(24, 'Sauce', 1.80, '2025-11-05'),
(25, 'Tomato', 2.10, '2025-11-05'),
(26, 'Cucumbers', 1.90, '2025-11-06'),
(27, 'Potatoes', 2.20, '2025-11-06'),
(28, 'Onion', 1.10, '2025-11-06'),
(29, 'Carrots', 1.30, '2025-11-06'),
(30, 'Cabbage', 1.50, '2025-11-06'),
(31, 'Sour cream', 2.60, '2025-11-07'),
(32, 'Cottage cheese', 3.10, '2025-11-07'),
(33, 'Juice', 2.80, '2025-11-07'),
(34, 'Water', 1.00, '2025-11-07'),
(35, 'Soda', 1.50, '2025-11-07'),
(36, 'Dumplings', 4.90, '2025-11-08'),
(37, 'Vareniki', 4.50, '2025-11-08'),
(38, 'Frozen vegetables', 3.70, '2025-11-08'),
(39, 'Pizza', 6.20, '2025-11-08'),
(40, 'Roll', 1.10, '2025-11-08'),
(41, 'Ketchup', 1.90, '2025-11-09'),
(42, 'Mayonnaise', 2.10, '2025-11-09'),
(43, 'Mustard', 1.30, '2025-11-09'),
(44, 'Horseradish', 1.20, '2025-11-09'),
(45, 'Margarine', 2.00, '2025-11-09'),
(46, 'Corn', 2.50, '2025-11-10'),
(47, 'Peas', 2.40, '2025-11-10'),
(48, 'Beans', 2.60, '2025-11-10'),
(49, 'Lentils', 2.80, '2025-11-10'),
(50, 'Buckwheat', 3.00, '2025-11-10'),
(51, 'Oatmeal', 2.20, '2025-11-11'),
(52, 'Muesli', 3.50, '2025-11-11'),
(53, 'Corn flakes', 3.10, '2025-11-11'),
(54, 'Shampoo', 4.20, '2025-11-11'),
(55, 'Soap', 1.00, '2025-11-11'),
(56, 'Toothpaste', 2.30, '2025-11-12'),
(57, 'Brush', 1.80, '2025-11-12'),
(58, 'Toilet paper', 3.00, '2025-11-12'),
(59, 'Napkins', 1.50, '2025-11-12'),
(60, 'Garbage bags', 2.70, '2025-11-12'),
(61, 'Laundry powder', 5.60, '2025-11-13'),
(62, 'Laundry gel', 6.10, '2025-11-13'),
(63, 'Air freshener', 3.20, '2025-11-13'),
(64, 'Sponges', 1.10, '2025-11-13'),
(65, 'Dishwashing liquid', 2.40, '2025-11-13'),
(66, 'Oat cookies', 2.60, '2025-11-14'),
(67, 'Croissants', 3.80, '2025-11-14'),
(68, 'Pastry', 4.10, '2025-11-14'),
(69, 'Cake', 7.50, '2025-11-14'),
(70, 'Ice cream', 3.60, '2025-11-14'),
(71, 'Processed cheese', 2.90, '2025-11-15'),
(72, 'Sausage', 5.20, '2025-11-15'),
(73, 'Hot dogs', 4.30, '2025-11-15'),
(74, 'Bacon', 6.00, '2025-11-15'),
(75, 'Ham', 5.80, '2025-11-15'),
(76, 'Dried fruits', 3.70, '2025-11-16'),
(77, 'Nuts', 4.90, '2025-11-16'),
(78, 'Sunflower seeds', 2.10, '2025-11-16'),
(79, 'Chips', 3.20, '2025-11-16'),
(80, 'Croutons', 1.90, '2025-11-16'),
(81, 'Tooth paste', 2.30, '2025-11-17'),
(82, 'Razors', 4.40, '2025-11-17'),
(83, 'Shaving foam', 3.60, '2025-11-17'),
(84, 'Deodorant', 4.10, '2025-11-17'),
(85, 'Shower gel', 3.90, '2025-11-17'),
(86, 'Cat food', 5.50, '2025-11-18'),
(87, 'Dog food', 6.20, '2025-11-18'),
(88, 'Litter', 4.80, '2025-11-18'),
(89, 'Pet toy', 3.30, '2025-11-18'),
(90, 'Treats', 2.70, '2025-11-18'),
(91, 'Magazine', 1.50, '2025-11-19'),
(92, 'Newspaper', 0.80, '2025-11-19'),
(93, 'Book', 6.90, '2025-11-19'),
(94, 'Notebook', 2.10, '2025-11-19'),
(95, 'Pen', 1.20, '2025-11-19');

-- --------------------------------------------------------

--
-- Структура таблицы `shop`
--

CREATE TABLE `shop` (
  `id` int NOT NULL,
  `title` varchar(128) NOT NULL,
  `price` varchar(32) NOT NULL,
  `imgs` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `shop`
--

INSERT INTO `shop` (`id`, `title`, `price`, `imgs`) VALUES
(2, 'Apple iPhone 16 128GB (Turquoise)', '2 350', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-biryuzovyj_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-biryuzovyj_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-biryuzovyj_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-biryuzovyj_4.jpg, '),
(3, 'Apple iPhone 16 128GB (pink)', '2 350', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-rozovyj_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-rozovyj_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-rozovyj_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-rozovyj_4.jpg, '),
(4, 'Apple iPhone 16 128GB (ultramarine)', '2 350', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-ultramarin_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-ultramarin_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-ultramarin_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-ultramarin_4.jpg, '),
(5, 'Apple iPhone 16 128GB (black)', '2 350', 'https://mock.prx.by/Storage/phones/o/smartfon-apple-iphone-16-128gb-chernyj_1.jpg, https://mock.prx.by/Storage/phones/o/smartfon-apple-iphone-16-128gb-chernyj_2.jpg, https://mock.prx.by/Storage/phones/o/smartfon-apple-iphone-16-128gb-chernyj_3.jpg, https://mock.prx.by/Storage/phones/o/smartfon-apple-iphone-16-128gb-chernyj_4.jpg, '),
(6, 'Apple iPhone 16 256GB (white)', '2 820', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-belyj_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-belyj_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-belyj_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-belyj_4.jpg, '),
(7, 'Apple iPhone 16 256GB (turquoise)', '2 820', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-biryuzovyj_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-biryuzovyj_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-biryuzovyj_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-biryuzovyj_4.jpg, '),
(8, 'Apple iPhone 16 256GB (pink)', '2 820', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-rozovyj_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-rozovyj_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-rozovyj_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-rozovyj_4.jpg, '),
(9, 'Apple iPhone 16 256GB (ultramarine)', '2 820', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-ultramarin_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-ultramarin_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-ultramarin_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-ultramarin_4.jpg, '),
(10, 'Apple iPhone 16 256GB (black)', '2 820', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-chernyj_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-chernyj_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-chernyj_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-256gb-chernyj_4.jpg, '),
(11, 'Apple iPhone 16 512GB (white)', '3 540', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-belyj_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-belyj_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-belyj_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-belyj_4.jpg, '),
(12, 'Apple iPhone 16 512GB (turquoise)', '3 540', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-biryuzovyj_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-biryuzovyj_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-biryuzovyj_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-biryuzovyj_4.jpg, '),
(13, 'Apple iPhone 16 512GB (pink)', '3 540', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-rozovyj_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-rozovyj_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-rozovyj_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-rozovyj_4.jpg, '),
(14, 'Apple iPhone 16 512GB (ultramarine)', '3 540', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-ultramarin_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-ultramarin_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-ultramarin_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-ultramarin_4.jpg, '),
(15, 'Apple iPhone 16 512GB (black)', '3 540', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-chernyj_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-chernyj_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-chernyj_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-512gb-chernyj_4.jpg, '),
(16, 'Apple iPhone 16 Pro 512GB (Desert Titan)', '4 120', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-512gb-pustynnyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-512gb-pustynnyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-512gb-pustynnyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-512gb-pustynnyj-titan_4.jpg, '),
(17, 'Apple iPhone 16 Pro 512GB (Black Titan)', '4 120', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-512gb-chernyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-512gb-chernyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-512gb-chernyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-512gb-chernyj-titan_4.jpg, '),
(18, 'Apple iPhone 16 Pro 1TB (White Titan)', '4 680', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-belyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-belyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-belyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-belyj-titan_4.jpg, '),
(19, 'Apple iPhone 16 Pro 1TB (Natural Titan)', '4 680', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-prirodnyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-prirodnyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-prirodnyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-prirodnyj-titan_4.jpg, '),
(20, 'Apple iPhone 16 Pro 1TB (Desert Titan)', '4 680', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-pustynnyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-pustynnyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-pustynnyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-pustynnyj-titan_4.jpg, '),
(21, 'Apple iPhone 16 Pro 1TB (Black Titan)', '4 680', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-chernyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-chernyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-chernyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-1tb-chernyj-titan_4.jpg, '),
(22, 'Apple iPhone 16 Pro Max 256GB (White Titan)', '3 740', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-256gb-belyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-256gb-belyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-256gb-belyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-256gb-belyj-titan_4.jpg, '),
(23, 'Apple iPhone 16 Pro Max 512GB (White Titan)', '4 450', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-belyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-belyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-belyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-belyj-titan_4.jpg, '),
(24, 'Apple iPhone 16 Pro Max 512GB (Natural Titan)', '4 450', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-prirodnyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-prirodnyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-prirodnyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-prirodnyj-titan_4.jpg, '),
(25, 'Apple iPhone 16 Pro Max 512GB (Desert Titan)', '4 450', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-pustynnyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-pustynnyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-pustynnyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-pustynnyj-titan_4.jpg, '),
(26, 'Apple iPhone 16 Pro Max 512GB (Black Titan)', '4 450', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-chernyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-chernyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-chernyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-512gb-chernyj-titan_4.jpg, '),
(27, 'Apple iPhone 16 Pro Max 1TB (White Titan)', '5 060', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-belyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-belyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-belyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-belyj-titan_4.jpg, '),
(28, 'Apple iPhone 16 Pro Max 1TB (Natural Titan)', '5 060', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-prirodnyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-prirodnyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-prirodnyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-prirodnyj-titan_4.jpg, '),
(29, 'Apple iPhone 16 Pro Max 1TB (Desert Titan)', '5 060', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-pustynnyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-pustynnyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-pustynnyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-pustynnyj-titan_4.jpg, '),
(30, 'Apple iPhone 16 Pro Max 1TB (Black Titan)', '5 060', 'https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-chernyj-titan_1.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-chernyj-titan_2.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-chernyj-titan_3.jpg, https://mock.prx.by/Storage/phones/o/apple-iphone-16-pro-max-1tb-chernyj-titan_4.jpg, ');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `shop`
--
ALTER TABLE `shop`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
