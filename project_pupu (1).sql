-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 10 Des 2025 pada 10.26
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project_pupu`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,0) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `shopee_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `description`, `image`, `shopee_url`) VALUES
(1, 'Ecentio outdoor bottle', 122598, 'Tumbler botol outdoor dari ecentio, cocok untuk kegiatan sehari-hari.', 'tumblerEcentio_1.JPEG', 'https://shopee.co.id/product/168272721/41160340471?d_id=d259b'),
(2, 'Tumbler Stainless Olahraga', 123627, 'Tumbler modern untuk olahraga.', 'tumblerEcentio_2.JPEG', 'https://id.shp.ee/f4U6zrB'),
(3, 'Tumbler Stainless Disney', 149195, 'Tumbler modern stainless untuk olahraga.', 'tumblerEcentio_3.JPEG', 'https://id.shp.ee/ujSxi8f'),
(4, 'Tumbler Portable Termos', 125048, 'Tumbler modern untuk olahraga.', 'tumblerecentio_4.jpeg', 'https://id.shp.ee/wY13B53'),
(5, 'Tumbler Portable Termos', 47500, 'Tumbler modern untuk olahraga.', 'tumblerecentio_5.jpeg', 'https://id.shp.ee/RZT9mNR'),
(6, 'Tumbler Ecentio Zootopia', 137121, 'Tumbler modern untuk olahraga.', 'tumblerecentio_6.jpeg', 'https://id.shp.ee/rLcPibG');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(12, 'piw', '$2y$10$P7uV.qzqyki1S9wDTODyAOCK5wOvdpPr6UX9PCuc5ZJIz4xc/sDI2', 'user'),
(13, 'ima', '$2y$10$bGOouVEViZKZuCGjLKszI.fwcwJwnnzMMF3vhZNbMYghIqX0Rc9ky', 'user'),
(14, 'Gistra', '$2y$10$BOw7w1oEA99yYnEAwsQ4Re.UTM2v9fZ20BasJIiXrzrKl3pU.heva', 'user'),
(15, 'erika', '827ccb0eea8a706c4c34a16891f84e7b', 'user'),
(16, 'dea', '827ccb0eea8a706c4c34a16891f84e7b', 'user'),
(17, 'erikaa', 'f1f4a3de50f3b8d7d265d36a3685d437', 'user'),
(18, 'piuu', '040b7cf4a55014e185813e0644502ea9', 'user'),
(19, 'pupuuuuu', '3d2172418ce305c7d16d4b05597c6a59', 'user'),
(20, 'deaa', 'b7bc2a2f5bb6d521e64c8974c143e9a0', 'user'),
(21, 'nabila', '6d071901727aec1ba6d8e2497ef5b709', 'user'),
(22, 'pupu', '1ef320ae5ff200d8b5bfd39a81dfb5ea', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
