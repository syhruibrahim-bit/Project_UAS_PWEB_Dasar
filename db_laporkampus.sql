
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `laporan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pelapor` varchar(100) NOT NULL,
  `mahasiswa_aktif` varchar(10) NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `nama_fasilitas` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `urgensi` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;
