-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Jan 2026 pada 18.47
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_bengkel`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `antrian`
--

CREATE TABLE `antrian` (
  `id` char(36) NOT NULL,
  `id_pengguna` char(36) DEFAULT NULL,
  `nomor_antrian` varchar(10) NOT NULL,
  `jenis_layanan` enum('servis ringan','servis berat','ganti oli','suku cadang') NOT NULL,
  `status` enum('menunggu','proses','selesai') DEFAULT 'menunggu',
  `qr_kode` text DEFAULT NULL,
  `dibuat_pada` datetime DEFAULT current_timestamp(),
  `nama_manual` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `antrian`
--

INSERT INTO `antrian` (`id`, `id_pengguna`, `nomor_antrian`, `jenis_layanan`, `status`, `qr_kode`, `dibuat_pada`, `nama_manual`) VALUES
('269a48b6-8ff6-4393-b21a-0f0e278ea150', NULL, '002', 'servis berat', 'selesai', NULL, '2025-12-13 22:44:51', 'Rafi Akbar'),
('6e7498bf-8383-4be4-b656-914e536f9970', NULL, '006', 'ganti oli', 'menunggu', NULL, '2025-12-13 22:45:51', 'Nabila Azzahara'),
('70e6229f-c910-4be8-b497-3a79408a78b7', NULL, '005', 'suku cadang', 'menunggu', NULL, '2025-12-13 22:45:38', 'Dimas Ramadhan'),
('86545bf8-5429-47f0-a391-b3625c602b9b', NULL, '007', 'servis berat', 'selesai', NULL, '2025-12-13 22:46:09', 'Hendra Wijaya'),
('8978f92f-ec4b-438c-b64a-be8f811e4d33', NULL, '003', 'servis ringan', 'selesai', NULL, '2025-12-13 22:45:03', 'Aditya Prakoso'),
('a4fc3f37-6873-463b-8b72-781918e57324', NULL, '001', 'ganti oli', 'selesai', NULL, '2025-12-13 22:43:47', 'Rizky Pratama'),
('d74fb96a-78ed-468a-ad8d-acbd0592f1b1', NULL, '004', 'ganti oli', 'selesai', NULL, '2025-12-13 22:45:14', 'Zahra Khairunnisa');

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notif` int(11) NOT NULL,
  `id_pengguna` char(36) DEFAULT NULL,
  `role` enum('user','operator') NOT NULL,
  `pesan` text DEFAULT NULL,
  `status` enum('baru','dibaca') DEFAULT 'baru',
  `dibuat_pada` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `notifikasi`
--

INSERT INTO `notifikasi` (`id_notif`, `id_pengguna`, `role`, `pesan`, `status`, `dibuat_pada`) VALUES
(24, NULL, 'operator', '<strong>Riki Andriann</strong> mendaftar antrian baru untuk layanan <em>servis ringan</em>', 'baru', '2025-07-09 00:05:59'),
(25, NULL, 'operator', '<strong>Riki Andriann</strong> mendaftar antrian baru untuk layanan <em>servis ringan</em>', 'baru', '2025-07-14 02:41:48'),
(26, NULL, 'operator', '<strong>Riki Andriann</strong> mendaftar antrian baru untuk layanan <em>ganti oli</em>', 'baru', '2025-12-11 21:49:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id` char(36) NOT NULL DEFAULT uuid(),
  `uuid` char(36) NOT NULL DEFAULT uuid(),
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `kata_sandi` varchar(255) DEFAULT NULL,
  `terverifikasi` tinyint(1) DEFAULT 0,
  `id_google` varchar(100) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `role` enum('user','operator') DEFAULT 'user',
  `oauth_provider` varchar(50) DEFAULT NULL,
  `foto_profile` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id`, `uuid`, `nama`, `email`, `kata_sandi`, `terverifikasi`, `id_google`, `dibuat_pada`, `diperbarui_pada`, `role`, `oauth_provider`, `foto_profile`) VALUES
('3fc41e98-54f8-11f0-ac2a-e89c25c290d5', '95384e65-09e9-48d5-a5dd-f4c2db987260', 'rikiii', 'kongbatee@gmail.com', '$2y$10$/HufI4Dqua87escejVuFMObPHYo9142A4GEL4yf/OAyfdkZt9mX22', 1, NULL, '2025-06-29 14:49:24', '2025-07-06 12:23:46', 'operator', NULL, '686a6ad2e150c.png'),
('9ab34fde-5389-11f0-b806-e89c25c290d5', 'f6229a52-fbcf-4f66-bb0c-15d8ea8fa058', 'Riki Andriann', 'rkiiandrian@gmail.com', '$2y$10$NGJBkyE4bDdBB31U.MW9aegQthkx0bBBHgdngagQHXDg2nIel.fSG', 1, NULL, '2025-06-27 19:04:53', '2025-07-04 16:25:34', 'user', 'google', '6868007318dee.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` varchar(36) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `ditampilkan` tinyint(1) DEFAULT 1,
  `dibuat_pada` datetime DEFAULT current_timestamp(),
  `diperbarui_pada` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama`, `deskripsi`, `harga`, `stok`, `foto`, `ditampilkan`, `dibuat_pada`, `diperbarui_pada`) VALUES
('a1f2b3c4-d5e6-7890-abcd-111111111111', 'Oli Top One', 'Oli sintetis kualitas tinggi untuk mesin motor harian.', 45000, 12, 'uploads/produk/57b68450e09e44878212a4baa5266bc5.png', 1, '2025-07-03 02:26:25', '2025-07-06 14:24:27'),
('a1f2b3c4-d5e6-7890-abcd-222222222222', 'Ban Corsa 80/90', 'Ban motor anti slip dengan daya cengkeram tinggi.', 165000, 7, 'uploads/produk/5976b18043cd76972a5019dbb44e4008.png', 1, '2025-07-03 02:26:25', '2025-07-02 21:41:42'),
('a1f2b3c4-d5e6-7890-abcd-333333333333', 'Aki Kering Yuasa', 'Aki kering cocok untuk motor matic & bebek.', 230000, 5, 'uploads/produk/dfcf4a5d418399ac0ab466ade2f96555.png', 1, '2025-07-03 02:26:25', '2025-07-02 21:41:51'),
('a1f2b3c4-d5e6-7890-abcd-444444444444', 'Kampas Rem Nissin', 'Kampas rem depan-belakang, tahan panas & awet.', 38000, 10, 'uploads/produk/763c87dd2cb5f23348a0e82d5cd7a19d.png', 1, '2025-07-03 02:26:25', '2025-07-02 21:41:57'),
('a1f2b3c4-d5e6-7890-abcd-555555555555', 'Lampu LED Motor', 'Lampu putih terang, cocok untuk semua jenis motor.', 28000, 20, 'uploads/produk/f2396e9f5b9fe59142d4147313b26c90.png', 1, '2025-07-03 02:26:25', '2025-07-02 21:42:04'),
('a1f2b3c4-d5e6-7890-abcd-666666666666', 'Busi NGK', 'Busi iridium NGK untuk performa motor lebih bertenaga.', 29000, 15, 'uploads/produk/b01267ebfc063d7c91243c6b3fecf7f9.png', 1, '2025-07-03 02:26:25', '2025-07-02 21:42:09'),
('a1f2b3c4-d5e6-7890-abcd-777777777777', 'Ban Dalam Swallow', 'Ban Dalam Terbaik super kuat dan tahan lama.', 80000, 12, 'uploads/produk/0a09bc4b686aefbae650c4f0e1bbd2d6.png', 1, '2025-07-03 02:26:25', '2025-07-02 21:42:17'),
('a1f2b3c4-d5e6-7890-abcd-888888888888', 'Spion Model Rizoma', 'Spion variasi model rizoma untuk tampilan sporty.', 55000, 8, 'uploads/produk/f42e99600b8b82d0f00f335e408e0d63.png', 1, '2025-07-03 02:26:25', '2025-07-02 21:42:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `promo`
--

CREATE TABLE `promo` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `promo`
--

INSERT INTO `promo` (`id`, `judul`, `deskripsi`) VALUES
(1, 'Diskon Servis Ringann!', 'Dapatkan potongan hingga 20% untuk Ganti Oli Top 1 bulan ini.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_servis`
--

CREATE TABLE `riwayat_servis` (
  `id_riwayat` int(11) NOT NULL,
  `id_pengguna` char(36) DEFAULT NULL,
  `layanan` varchar(100) DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `status` enum('selesai','dibatalkan') DEFAULT 'selesai',
  `catatan` text DEFAULT NULL,
  `dibuat_pada` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `riwayat_servis`
--

INSERT INTO `riwayat_servis` (`id_riwayat`, `id_pengguna`, `layanan`, `tanggal`, `status`, `catatan`, `dibuat_pada`) VALUES
(17, '9ab34fde-5389-11f0-b806-e89c25c290d5', 'servis ringan', '2025-07-09 00:05:59', 'selesai', 'Antrian yang telah selesai', '2025-07-10 08:40:11'),
(18, '9ab34fde-5389-11f0-b806-e89c25c290d5', 'servis ringan', '2025-07-14 02:41:48', 'selesai', 'Antrian yang telah selesai', '2025-12-11 21:30:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `scan_qr`
--

CREATE TABLE `scan_qr` (
  `id` char(36) NOT NULL DEFAULT uuid(),
  `id_antrian` char(36) DEFAULT NULL,
  `id_operator` char(36) DEFAULT NULL,
  `dipindai_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `verifikasi_email`
--

CREATE TABLE `verifikasi_email` (
  `id` int(11) NOT NULL,
  `id_pengguna` char(36) DEFAULT NULL,
  `token` varchar(255) NOT NULL,
  `kadaluarsa` datetime NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `antrian`
--
ALTER TABLE `antrian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pengguna` (`id_pengguna`);

--
-- Indeks untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notif`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uuid` (`uuid`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `riwayat_servis`
--
ALTER TABLE `riwayat_servis`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indeks untuk tabel `scan_qr`
--
ALTER TABLE `scan_qr`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_antrian` (`id_antrian`),
  ADD KEY `id_operator` (`id_operator`);

--
-- Indeks untuk tabel `verifikasi_email`
--
ALTER TABLE `verifikasi_email`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `promo`
--
ALTER TABLE `promo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `riwayat_servis`
--
ALTER TABLE `riwayat_servis`
  MODIFY `id_riwayat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `verifikasi_email`
--
ALTER TABLE `verifikasi_email`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `antrian`
--
ALTER TABLE `antrian`
  ADD CONSTRAINT `fk_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`uuid`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `riwayat_servis`
--
ALTER TABLE `riwayat_servis`
  ADD CONSTRAINT `riwayat_servis_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `scan_qr`
--
ALTER TABLE `scan_qr`
  ADD CONSTRAINT `scan_qr_ibfk_1` FOREIGN KEY (`id_antrian`) REFERENCES `antrian` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `scan_qr_ibfk_2` FOREIGN KEY (`id_operator`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `verifikasi_email`
--
ALTER TABLE `verifikasi_email`
  ADD CONSTRAINT `verifikasi_email_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
