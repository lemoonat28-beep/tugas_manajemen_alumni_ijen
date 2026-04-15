-- SQL Dump untuk Database: db_alumni
-- Buat database ini di phpMyAdmin sebelum mengimpor

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

--
-- Struktur dari tabel `alumni`
--

CREATE TABLE `alumni` (
  `id_alumni` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `angkatan` varchar(4) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  PRIMARY KEY (`id_alumni`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `alumni`
--

INSERT INTO `alumni` (`nama`, `angkatan`, `jurusan`) VALUES
('Bintang', '2025', 'Rekayasa Perangkat Lunak'),
('Raka pamunkas', '2026', 'Rekayasa Perangkat Lunak'),
('Azni Lampung', '2026', 'Rekayasa Perangkat Lunak'),
('amil', '2026', 'Teknik Komputer Jaringan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('admin','user','superadmin') NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`username`, `password`, `role`) VALUES
('admin', 'password', 'admin'),
('user', 'password11', 'user');

COMMIT;