-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Jun 2026 pada 18.25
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
-- Database: `native_bite`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `produk_id` int(11) DEFAULT NULL,
  `total_bayar` decimal(10,2) NOT NULL,
  `status_pengiriman` varchar(50) DEFAULT 'DIPROSES',
  `status_dana` varchar(50) DEFAULT 'DITAHAN',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `produk_id`, `total_bayar`, `status_pengiriman`, `status_dana`, `created_at`) VALUES
(1, 1, 1, 150000.00, 'DIKIRIM', 'DITAHAN', '2026-06-14 02:14:10'),
(2, 1, 2, 45000.00, 'SELESAI', 'DITERUSKAN', '2026-06-14 02:14:10'),
(3, 1, 2, 45000.00, 'DIPROSES', 'DITAHAN', '2026-06-14 06:24:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk_kuliner`
--

CREATE TABLE `produk_kuliner` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `produsen_id` int(11) DEFAULT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `is_native_verified` tinyint(1) DEFAULT 0,
  `koordinat_lokasi` varchar(100) DEFAULT NULL,
  `stok` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk_kuliner`
--

INSERT INTO `produk_kuliner` (`id`, `produsen_id`, `nama_produk`, `harga`, `kategori`, `is_native_verified`, `koordinat_lokasi`, `stok`) VALUES
(1, 1, 'Rendang Daging Sapi Premium (Kemasan Vakum 500g)', 150000.00, 'Makanan Berat', 1, '-0.3050,100.3692', 50),
(2, 2, 'Iwak Gereh Pe (Ikan Asin Pari Tradisional)', 45000.00, 'Lauk Pauk', 1, '-6.8943,112.0652', 100),
(3, 1, 'Bumbu Rendang Instan', 35000.00, 'Bumbu & Rempah', 0, '-0.3050,100.3692', 200);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produsen_profiles`
--

CREATE TABLE `produsen_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `nama_toko` varchar(100) NOT NULL,
  `asal_provinsi` varchar(50) NOT NULL,
  `cerita_sejarah` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produsen_profiles`
--

INSERT INTO `produsen_profiles` (`id`, `user_id`, `nama_toko`, `asal_provinsi`, `cerita_sejarah`, `created_at`) VALUES
(1, 2, 'Rendang Asli Nenek', 'Sumatera Barat', 'Resep rendang hitam pekat ini diturunkan dari tiga generasi sejak 1950 di Bukittinggi, dimasak lambat selama 8 jam menggunakan kayu bakar.', '2026-06-14 02:11:07'),
(2, 3, 'Iwak Gereh Pe Legendaris', 'Jawa Timur', 'Dibuat langsung oleh pengrajin tradisional di pesisir Tuban menggunakan ikan pari pilihan dan proses penggaraman alami tanpa pengawet.', '2026-06-14 02:11:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL,
  `alamat_lengkap` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `alamat_lengkap`, `created_at`) VALUES
(1, 'Ahmad Konsumen', 'ahmad@email.com', 'hashpassword123', 'konsumen', 'Bandung, Jawa Barat', '2026-06-14 02:14:09'),
(2, 'Budi Penjual', 'budi.rendang@email.com', 'hashpassword123', 'produsen', 'Bukittinggi, Sumatera Barat', '2026-06-14 02:14:09'),
(3, 'Kakek Tuban', 'kakek.iwak@email.com', 'hashpassword123', 'produsen', 'Tuban, Jawa Timur', '2026-06-14 02:14:09');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `produk_kuliner`
--
ALTER TABLE `produk_kuliner`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `produsen_profiles`
--
ALTER TABLE `produsen_profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `produk_kuliner`
--
ALTER TABLE `produk_kuliner`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `produsen_profiles`
--
ALTER TABLE `produsen_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
