-- Database: `webdailyjournal`
CREATE DATABASE IF NOT EXISTS `webdailyjournal` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `webdailyjournal`;

-- Struktur tabel `article`
CREATE TABLE IF NOT EXISTS `article` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` text DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `gambar` text DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data awal untuk tabel `article`
INSERT INTO `article` (`id`, `judul`, `isi`, `gambar`, `tanggal`, `username`) VALUES
(1, 'Dark Souls', 'Menjelajahi dunia Lordran dan Lothric yang penuh tantangan, menguji kesabaran, dan mengalahkan boss-boss legendaris.', 'dark_souls.jpg', '2026-12-04 08:44:15', 'admin'),
(2, 'CS2 (Counter-Strike 2)', 'Mengasah aim, eksekusi strategi Premier mode bersama tim, dan mengabadikan momen clutch di setiap match.', 'cs2.jpg', '2026-12-04 08:44:15', 'admin'),
(3, 'Elden Ring', 'Mengarungi luasnya The Lands Between, menantang para Demigod, dan berjuang menjadi Elden Lord berikutnya.', 'elden_ring.jpg', '2026-12-04 08:44:15', 'admin'),
(4, 'DayZ', 'Bertahan hidup di dunia post-apocalyptic Chernarus, mencari perlengkapan, menghadapi zombie serta survivor lain dengan penuh kewaspadaan.', 'dayz.jpg', '2026-12-31 16:40:00', 'admin');

-- Struktur tabel `user`
CREATE TABLE IF NOT EXISTS `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` text NOT NULL,
  `foto` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data awal untuk tabel `user` (username: admin, password: 123)
INSERT INTO `user` (`id`, `username`, `password`, `foto`) VALUES
(1, 'admin', '202cb962ac59075b964b07152d234b70', '');
