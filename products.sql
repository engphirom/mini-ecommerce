-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 03:18 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: ministore_db
--

--
-- Dumping data for table products
--

INSERT INTO products (product_id, name, description, price, stock, image_url, status, created_at, updated_at) VALUES
(1, 'EFR109L-7A', 'Some sports cars are admired not only for their performance, but for the timeless elegance and dynamic spirit they retain through the years. Inspired by that enduring appeal, the EFR-109 draws on those qualities in a clean three-hand design.', 99.00, 10, '/storage/products/wsFmrNOk1iLuzqQtdOVBk5sAYquNb54KxmGVJOiW.jpg', 'ACTIVE', '2026-12-14 06:26:05', '2026-12-14 06:26:05'),
(2, 'EFV160D-7AV', 'Introducing an EDIFICE for motorsports fans and car enthusiasts — a refined timepiece sporting the legendary Clous de Paris pattern.', 120.00, 5, '/storage/products/bnHuQZgHHDOCVrWBRggZxvaRJlaJ98Ygn5EW2ZEN.jpg', 'ACTIVE', '2026-12-14 06:27:31', '2026-12-14 06:27:31'),
(3, 'EFK110D-1A', 'CASIO EDIFICE presents a EFK-110D timepiece, the sports car enthusiast’s favorite. This automatic, three-hand beauty brings sophisticated, refined style to your wrist.', 300.00, 15, '/storage/products/ammcxJDnHIn7aYAbRn5KucCTrUVOfLYD71KRfdB6.jpg', 'ACTIVE', '2026-12-14 06:29:34', '2026-12-14 06:29:34'),
(4, 'MTP1302D-3AVT', 'Introducing the Casio MTP-1302D-3AV Men\'s Watch, a perfect blend of style and functionality. This exquisite green dial watch from Casio\'s collection embodies timeless elegance, making it a must-have accessory for the modern man.', 89.95, 8, '/storage/products/Vd0lfeHIazMKjI3uTFbWdPeZIlyPN53fIdswSGAG.jpg', 'ACTIVE', '2026-12-14 06:31:56', '2026-12-14 06:31:56'),
(5, 'AQ240E-1A', 'Give your retro style a modern twist, or your contemporary fashion a vintage flair, with the cool class of the analog-digital AQ-240.', 69.95, 5, '/storage/products/5UlwGoMj8PqDENNIsS6rUz6sDyRdqbOa70NSMfXk.jpg', 'ACTIVE', '2026-12-14 06:56:46', '2026-12-14 06:56:46'),
(6, 'SAN100H-7B', 'SADOKEI, the “Sauna Watch,” is a wristwatch designed specifically for sauna enthusiasts.\r\nInspired by Japan’s unique sauna culture, it is engineered with features that allow you to fully enjoy high-heat, high-humidity environments with confidence.', 110.00, 10, '/storage/products/AS7734cT9aEATm61gAnwUlT5bVBJFCZDDl1hJCQI.jpg', 'ACTIVE', '2026-12-14 06:59:47', '2026-12-14 06:59:47'),
(7, 'MTPB190D-7BV', 'Classic design', 110.00, 7, '/storage/products/YK95NpdAGibhxv7sVpHH2KUdmL7PxsPeHrIGMAQF.jpg', 'ACTIVE', '2026-12-14 07:01:08', '2026-12-14 07:01:08'),
(8, 'OCWS7000D-7A', 'Based on the brand concept of \"Elegance, Technology,\" this model uses a high-quality white design from the OCEANUS Manta, renowned high-quality finish and a thin and beautiful form.', 1500.00, 10, '/storage/products/l80ukzKlOrF5dLu0EYTs5GLfVHUAUJsGyvSQ9QP7.jpg', 'ACTIVE', '2026-12-14 07:02:08', '2026-12-14 07:02:46');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
