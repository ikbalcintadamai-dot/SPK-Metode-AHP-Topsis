-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 25 Des 2025 pada 10.29
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `trial2`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_alternatif`
--

CREATE TABLE `tb_alternatif` (
  `kode_alternatif` varchar(16) NOT NULL,
  `tahun` year(4) NOT NULL,
  `nama_alternatif` varchar(256) NOT NULL DEFAULT '',
  `jabatan` varchar(256) NOT NULL DEFAULT '',
  `total` double NOT NULL,
  `rank` int(11) NOT NULL DEFAULT 0,
  `id_periode` int(11) NOT NULL,
  `id_alternatif` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_alternatif`
--

INSERT INTO `tb_alternatif` (`kode_alternatif`, `tahun`, `nama_alternatif`, `jabatan`, `total`, `rank`, `id_periode`, `id_alternatif`) VALUES
('BI.283/N/2023', 2025, 'IVAN PILO A.Md ALIAS IVAN BIN YOHANES BUNGA', 'Narkotika', 0.57255333275592, 7, 17, 76),
('BI.112/N/2024', 2025, 'AUGUST MELANZ EDWAR BIN FREDERIK', 'Narkotika', 0.76780285673519, 4, 17, 77),
('BI.270/N/2023', 2025, 'NELSON TANBARA MULI BIN ROBERT RESTONO TANDRI', 'Narkotika', 0.17861874175877, 13, 17, 75),
('BI.272/N/2024', 2025, 'ARNOLD SIBORO BIN JOSMAR SIBORO', 'Narkotika', 0.57255333275592, 6, 17, 74),
('BI. 154/U/2021', 2025, 'BAYU SAPUTRA BIN MATIUS', 'Perlindungan Anak', 0.23219714326481, 12, 17, 73),
('BI.158/N/2021', 2025, 'HARYANTO ALIAS RIYAN BIN NASOHA', 'Narkotika', 0.80430062894434, 3, 17, 72),
('BI.25/U/2024', 2025, 'HABEL BIN EDO BIN (ALM) EDO', 'Senjata Tajam', 0.83915275753046, 2, 17, 71),
('BI.141/U/2022', 2025, 'SILAS SIKA BIN SEPERINUS SEPE', 'Pembunuhan', 0.48286711712782, 9, 17, 70),
('BI.69/N/2022', 2025, 'ADRIANUS ONIBALA Alias ADI  Bin OBERLIN ONIBALA BIN ABERLIN ONEBALA', 'Narkotika', 1, 1, 17, 69),
('BI.199/N/2023', 2025, 'MARCWAN I DUALANGI BIN IRWAN SAHARI', 'Narkotika', 0.48286711712782, 10, 17, 68),
('BI.08/U/2024', 2025, 'EDI BIN BUDDING', 'Perlindungan Anak', 0.48286711712782, 8, 19, 66),
('BI.261/N/2024', 2025, 'GERIKA SIMANUNGKALIT BIN EDISON MANGARADJA SIMANUNGKALIT', 'Narkotika', 0.4137986398092, 11, 17, 67),
('BI.112/N/2024', 2025, 'AUGUST MELANZ EDWAR BIN FREDERIK', 'Narkotika', 0.76780285673519, 4, 19, 64),
('BI.194/U/2022', 2025, 'YERIKHO ALDILLA MUSALI BIN TONI', 'Perlindungan Anak', 0.57255333275592, 5, 19, 65),
('BI.283/N/2023', 2025, 'IVAN PILO A.Md ALIAS IVAN BIN YOHANES BUNGA', 'Narkotika', 0.57255333275592, 7, 19, 63),
('BI.270/N/2023', 2025, 'NELSON TANBARA MULI BIN ROBERT RESTONO TANDRI', 'Narkotika', 0.17861874175877, 13, 19, 62),
('BI. 154/U/2021', 2025, 'BAYU SAPUTRA BIN MATIUS', 'Perlindungan Anak', 0.23219714326481, 12, 19, 60),
('BI.272/N/2024', 2025, 'ARNOLD SIBORO BIN JOSMAR SIBORO', 'Narkotika', 0.57255333275592, 6, 19, 61),
('BI.158/N/2021', 2025, 'HARYANTO ALIAS RIYAN BIN NASOHA', 'Narkotika', 0.80430062894434, 3, 19, 59),
('BI.25/U/2024', 2025, 'HABEL BIN EDO BIN (ALM) EDO', 'Senjata Tajam', 0.83915275753046, 2, 19, 58),
('BI.141/U/2022', 2025, 'SILAS SIKA BIN SEPERINUS SEPE', 'Pembunuhan', 0.48286711712782, 9, 19, 57),
('BI.69/N/2022', 2025, 'ADRIANUS ONIBALA Alias ADI  Bin OBERLIN ONIBALA BIN ABERLIN ONEBALA', 'Narkotika', 1, 1, 19, 56),
('BI.199/N/2023', 2025, 'MARCWAN I DUALANGI BIN IRWAN SAHARI', 'Narkotika', 0.48286711712782, 10, 19, 55),
('BI.261/N/2024', 2025, 'GERIKA SIMANUNGKALIT BIN EDISON MANGARADJA SIMANUNGKALIT', 'Narkotika', 0.4137986398092, 11, 19, 54),
('BI.194/U/2022', 2025, 'YERIKHO ALDILLA MUSALI BIN TONI', 'Perlindungan Anak', 0.57255333275592, 5, 17, 78),
('BI.08/U/2024', 2025, 'EDI BIN BUDDING', 'Perlindungan Anak', 0.48286711712782, 8, 17, 79),
('BI.261/N/2024', 2024, 'GERIKA SIMANUNGKALIT BIN EDISON MANGARADJA SIMANUNGKALIT', 'Narkotika', 0.4137986398092, 11, 18, 80),
('BI.199/N/2023', 2024, 'MARCWAN I DUALANGI BIN IRWAN SAHARI', 'Narkotika', 0.48286711712782, 10, 18, 81),
('BI.69/N/2022', 2024, 'ADRIANUS ONIBALA Alias ADI  Bin OBERLIN ONIBALA BIN ABERLIN ONEBALA', 'Narkotika', 1, 1, 18, 82),
('BI.141/U/2022', 2024, 'SILAS SIKA BIN SEPERINUS SEPE', 'Pembunuhan', 0.48286711712782, 9, 18, 83),
('BI.25/U/2024', 2024, 'HABEL BIN EDO BIN (ALM) EDO', 'Senjata Tajam', 0.83915275753046, 2, 18, 84),
('BI.158/N/2021', 2024, 'HARYANTO ALIAS RIYAN BIN NASOHA', 'Narkotika', 0.80430062894434, 3, 18, 85),
('BI. 154/U/2021', 2024, 'BAYU SAPUTRA BIN MATIUS', 'Perlindungan Anak', 0.23219714326481, 12, 18, 86),
('BI.272/N/2024', 2024, 'ARNOLD SIBORO BIN JOSMAR SIBORO', 'Narkotika', 0.57255333275592, 6, 18, 87),
('BI.270/N/2023', 2024, 'NELSON TANBARA MULI BIN ROBERT RESTONO TANDRI', 'Narkotika', 0.17861874175877, 13, 18, 88),
('BI.283/N/2023', 2024, 'IVAN PILO A.Md ALIAS IVAN BIN YOHANES BUNGA', 'Narkotika', 0.57255333275592, 7, 18, 89),
('BI.112/N/2024', 2024, 'AUGUST MELANZ EDWAR BIN FREDERIK', 'Narkotika', 0.76780285673519, 4, 18, 90),
('BI.194/U/2022', 2024, 'YERIKHO ALDILLA MUSALI BIN TONI', 'Perlindungan Anak', 0.57255333275592, 5, 18, 91),
('BI.08/U/2024', 2024, 'EDI BIN BUDDING', 'Perlindungan Anak', 0.48286711712782, 8, 18, 92),
('BI.261/N/2024', 2025, 'GERIKA SIMANUNGKALIT BIN EDISON MANGARADJA SIMANUNGKALIT', 'Narkotika', 0.4137986398092, 11, 16, 93),
('BI.199/N/2023', 2025, 'MARCWAN I DUALANGI BIN IRWAN SAHARI', 'Narkotika', 0.48286711712782, 10, 16, 94),
('BI.69/N/2022', 2025, 'ADRIANUS ONIBALA Alias ADI  Bin OBERLIN ONIBALA BIN ABERLIN ONEBALA', 'Narkotika', 1, 1, 16, 95),
('BI.141/U/2022', 2025, 'SILAS SIKA BIN SEPERINUS SEPE', 'Pembunuhan', 0.48286711712782, 9, 16, 96),
('BI.25/U/2024', 2025, 'HABEL BIN EDO BIN (ALM) EDO', 'Senjata Tajam', 0.83915275753046, 2, 16, 97),
('BI.158/N/2021', 2025, 'HARYANTO ALIAS RIYAN BIN NASOHA', 'Narkotika', 0.80430062894434, 3, 16, 98),
('BI. 154/U/2021', 2025, 'BAYU SAPUTRA BIN MATIUS', 'Perlindungan Anak', 0.23219714326481, 12, 16, 99),
('BI.272/N/2024', 2025, 'ARNOLD SIBORO BIN JOSMAR SIBORO', 'Narkotika', 0.57255333275592, 6, 16, 100),
('BI.270/N/2023', 2025, 'NELSON TANBARA MULI BIN ROBERT RESTONO TANDRI', 'Narkotika', 0.17861874175877, 13, 16, 101),
('BI.283/N/2023', 2025, 'IVAN PILO A.Md ALIAS IVAN BIN YOHANES BUNGA', 'Narkotika', 0.57255333275592, 7, 16, 102),
('BI.112/N/2024', 2025, 'AUGUST MELANZ EDWAR BIN FREDERIK', 'Narkotika', 0.76780285673519, 4, 16, 103),
('BI.194/U/2022', 2025, 'YERIKHO ALDILLA MUSALI BIN TONI', 'Perlindungan Anak', 0.57255333275592, 5, 16, 104),
('BI.08/U/2024', 2025, 'EDI BIN BUDDING', 'Perlindungan Anak', 0.48286711712782, 8, 16, 105),
('BI.261/N/2024', 2026, 'GERIKA SIMANUNGKALIT BIN EDISON MANGARADJA SIMANUNGKALIT', 'Narkotika', 0.4137986398092, 11, 20, 106),
('BI.199/N/2023', 2026, 'MARCWAN I DUALANGI BIN IRWAN SAHARI', 'Narkotika', 0.48286711712782, 10, 20, 107),
('BI.69/N/2022', 2026, 'ADRIANUS ONIBALA Alias ADI  Bin OBERLIN ONIBALA BIN ABERLIN ONEBALA', 'Narkotika', 1, 1, 20, 108),
('BI.141/U/2022', 2026, 'SILAS SIKA BIN SEPERINUS SEPE', 'Pembunuhan', 0.48286711712782, 9, 20, 109),
('BI.25/U/2024', 2026, 'HABEL BIN EDO BIN (ALM) EDO', 'Senjata Tajam', 0.83915275753046, 2, 20, 110),
('BI.158/N/2021', 2026, 'HARYANTO ALIAS RIYAN BIN NASOHA', 'Narkotika', 0.80430062894434, 3, 20, 111),
('BI. 154/U/2021', 2026, 'BAYU SAPUTRA BIN MATIUS', 'Perlindungan Anak', 0.23219714326481, 12, 20, 112),
('BI.272/N/2024', 2026, 'ARNOLD SIBORO BIN JOSMAR SIBORO', 'Narkotika', 0.57255333275592, 6, 20, 113),
('BI.270/N/2023', 2026, 'NELSON TANBARA MULI BIN ROBERT RESTONO TANDRI', 'Narkotika', 0.17861874175877, 13, 20, 114),
('BI.283/N/2023', 2026, 'IVAN PILO A.Md ALIAS IVAN BIN YOHANES BUNGA', 'Narkotika', 0.57255333275592, 7, 20, 115),
('BI.112/N/2024', 2026, 'AUGUST MELANZ EDWAR BIN FREDERIK', 'Narkotika', 0.76780285673519, 4, 20, 116),
('BI.194/U/2022', 2026, 'YERIKHO ALDILLA MUSALI BIN TONI', 'Perlindungan Anak', 0.57255333275592, 5, 20, 117),
('BI.08/U/2024', 2026, 'EDI BIN BUDDING', 'Perlindungan Anak', 0.48286711712782, 8, 20, 118);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kriteria`
--

CREATE TABLE `tb_kriteria` (
  `kode_kriteria` varchar(16) NOT NULL,
  `tahun` year(4) NOT NULL,
  `nama_kriteria` varchar(256) NOT NULL,
  `atribut` varchar(256) NOT NULL DEFAULT 'benefit',
  `id_periode` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_kriteria`
--

INSERT INTO `tb_kriteria` (`kode_kriteria`, `tahun`, `nama_kriteria`, `atribut`, `id_periode`) VALUES
('LM26', 2026, 'LAMA TAHANAN', 'benefit', 20),
('PLG', 2024, 'PELANGGARAN', 'cost', 18),
('PRP', 2024, 'PROGRAM PEMBINAAN', 'benefit', 18),
('KBK', 2024, 'KELAKUAN BAIK', 'benefit', 18),
('LMT', 2024, 'LAMA TAHANAN', 'benefit', 18),
('PRP', 2025, 'PROGRAM PEMBINAAN', 'benefit', 17),
('KLB', 2025, 'KELAKUAN BAIK', 'benefit', 17),
('LMT', 2025, 'LAMA TAHANAN', 'benefit', 17),
('PLG', 2025, 'PELANGGARAN', 'cost', 17),
('PL', 2025, 'PELANGGARAN', 'cost', 19),
('PP', 2025, 'PROGRAM PEMBINAAN', 'benefit', 19),
('KB', 2025, 'KELAKUAN BAIK', 'benefit', 19),
('LM', 2025, 'LAMA TAHANAN', 'benefit', 19),
('b', 2025, 'b2', 'cost', 16),
('a', 2025, 'A1', 'benefit', 16),
('PLG', 2026, 'PELANGGARAN', 'cost', 20);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_periode`
--

CREATE TABLE `tb_periode` (
  `id_periode` int(11) NOT NULL,
  `tahun` year(4) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_periode`
--

INSERT INTO `tb_periode` (`id_periode`, `tahun`, `nama`, `keterangan`) VALUES
(16, 2025, 'RU KEMERDEKAAN', 'HARI KEMERDEKAAN'),
(17, 2025, 'RK NYEPI25', 'HARI RAYA NYEPI'),
(18, 2024, 'RK NATAL24', 'HARI RAYA NATAL'),
(19, 2025, 'RK NATAL25', 'HARI RAYA NATAL'),
(20, 2026, 'RU KEMERDEKAAN26', 'KEMERDEKAAN');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_rel_alternatif`
--

CREATE TABLE `tb_rel_alternatif` (
  `ID` int(11) NOT NULL,
  `tahun` year(4) DEFAULT NULL,
  `kode_alternatif` varchar(16) DEFAULT NULL,
  `kode_kriteria` varchar(16) DEFAULT NULL,
  `nilai` double DEFAULT NULL,
  `id_periode` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_rel_alternatif`
--

INSERT INTO `tb_rel_alternatif` (`ID`, `tahun`, `kode_alternatif`, `kode_kriteria`, `nilai`, `id_periode`) VALUES
(1512, 2024, 'BI.08/U/2024', 'LMT', 2, 18),
(1511, 2024, 'BI.08/U/2024', 'KBK', 2, 18),
(1510, 2024, 'BI.08/U/2024', 'PRP', 2, 18),
(1509, 2024, 'BI.08/U/2024', 'PLG', 2, 18),
(1508, 2024, 'BI.194/U/2022', 'LMT', 0, 18),
(1507, 2024, 'BI.194/U/2022', 'KBK', 0, 18),
(1499, 2024, 'BI.283/N/2023', 'KBK', 0, 18),
(1500, 2024, 'BI.283/N/2023', 'LMT', 0, 18),
(1501, 2024, 'BI.112/N/2024', 'PLG', 3, 18),
(1502, 2024, 'BI.112/N/2024', 'PRP', 3, 18),
(1503, 2024, 'BI.112/N/2024', 'KBK', 3, 18),
(1504, 2024, 'BI.112/N/2024', 'LMT', 3, 18),
(1505, 2024, 'BI.194/U/2022', 'PLG', 0, 18),
(1506, 2024, 'BI.194/U/2022', 'PRP', 0, 18),
(1564, 2026, 'BI.08/U/2024', 'PLG', 0, 20),
(1563, 2026, 'BI.08/U/2024', 'LM26', 0, 20),
(1561, 2026, 'BI.194/U/2022', 'LM26', 0, 20),
(1560, 2026, 'BI.112/N/2024', 'PLG', 0, 20),
(1559, 2026, 'BI.112/N/2024', 'LM26', 0, 20),
(1557, 2026, 'BI.283/N/2023', 'LM26', 0, 20),
(1556, 2026, 'BI.270/N/2023', 'PLG', 0, 20),
(1555, 2026, 'BI.270/N/2023', 'LM26', 0, 20),
(1554, 2026, 'BI.272/N/2024', 'PLG', 0, 20),
(1552, 2026, 'BI. 154/U/2021', 'PLG', 9, 20),
(1551, 2026, 'BI. 154/U/2021', 'LM26', 8, 20),
(1549, 2026, 'BI.158/N/2021', 'LM26', 0, 20),
(1547, 2026, 'BI.25/U/2024', 'LM26', 0, 20),
(1545, 2026, 'BI.141/U/2022', 'LM26', 0, 20),
(1546, 2026, 'BI.141/U/2022', 'PLG', 0, 20),
(1543, 2026, 'BI.69/N/2022', 'LM26', 0, 20),
(1542, 2026, 'BI.199/N/2023', 'PLG', 0, 20),
(1541, 2026, 'BI.199/N/2023', 'LM26', 0, 20),
(1540, 2026, 'BI.261/N/2024', 'PLG', 0, 20),
(1539, 2026, 'BI.261/N/2024', 'LM26', 0, 20),
(1537, 2025, 'BI.08/U/2024', 'b', 0, 16),
(1536, 2025, 'BI.194/U/2022', 'a', 0, 16),
(1531, 2025, 'BI.283/N/2023', 'b', 0, 16),
(1530, 2025, 'BI.270/N/2023', 'a', 0, 16),
(1529, 2025, 'BI.270/N/2023', 'b', 0, 16),
(1528, 2025, 'BI.272/N/2024', 'a', 0, 16),
(1527, 2025, 'BI.272/N/2024', 'b', 0, 16),
(1526, 2025, 'BI. 154/U/2021', 'a', 0, 16),
(1525, 2025, 'BI. 154/U/2021', 'b', 0, 16),
(1524, 2025, 'BI.158/N/2021', 'a', 0, 16),
(1523, 2025, 'BI.158/N/2021', 'b', 0, 16),
(1522, 2025, 'BI.25/U/2024', 'a', 0, 16),
(1521, 2025, 'BI.25/U/2024', 'b', 0, 16),
(1520, 2025, 'BI.141/U/2022', 'a', 0, 16),
(1519, 2025, 'BI.141/U/2022', 'b', 0, 16),
(1518, 2025, 'BI.69/N/2022', 'a', 0, 16),
(1517, 2025, 'BI.69/N/2022', 'b', 0, 16),
(1516, 2025, 'BI.199/N/2023', 'a', 0, 16),
(1515, 2025, 'BI.199/N/2023', 'b', 0, 16),
(1514, 2025, 'BI.261/N/2024', 'a', 0, 16),
(1513, 2025, 'BI.261/N/2024', 'b', 0, 16),
(1492, 2024, 'BI.272/N/2024', 'LMT', 0, 18),
(1493, 2024, 'BI.270/N/2023', 'PLG', 0, 18),
(1494, 2024, 'BI.270/N/2023', 'PRP', 0, 18),
(1495, 2024, 'BI.270/N/2023', 'KBK', 0, 18),
(1496, 2024, 'BI.270/N/2023', 'LMT', 0, 18),
(1497, 2024, 'BI.283/N/2023', 'PLG', 0, 18),
(1538, 2025, 'BI.08/U/2024', 'a', 0, 16),
(1532, 2025, 'BI.283/N/2023', 'a', 0, 16),
(1533, 2025, 'BI.112/N/2024', 'b', 0, 16),
(1534, 2025, 'BI.112/N/2024', 'a', 0, 16),
(1535, 2025, 'BI.194/U/2022', 'b', 0, 16),
(1562, 2026, 'BI.194/U/2022', 'PLG', 0, 20),
(1558, 2026, 'BI.283/N/2023', 'PLG', 0, 20),
(1553, 2026, 'BI.272/N/2024', 'LM26', 0, 20),
(1550, 2026, 'BI.158/N/2021', 'PLG', 0, 20),
(1544, 2026, 'BI.69/N/2022', 'PLG', 0, 20),
(1548, 2026, 'BI.25/U/2024', 'PLG', 0, 20),
(1498, 2024, 'BI.283/N/2023', 'PRP', 0, 18),
(1491, 2024, 'BI.272/N/2024', 'KBK', 0, 18),
(1490, 2024, 'BI.272/N/2024', 'PRP', 0, 18),
(1489, 2024, 'BI.272/N/2024', 'PLG', 0, 18),
(1488, 2024, 'BI. 154/U/2021', 'LMT', 1, 18),
(1487, 2024, 'BI. 154/U/2021', 'KBK', 1, 18),
(1486, 2024, 'BI. 154/U/2021', 'PRP', 1, 18),
(1479, 2024, 'BI.25/U/2024', 'KBK', 0, 18),
(1485, 2024, 'BI. 154/U/2021', 'PLG', 1, 18),
(1484, 2024, 'BI.158/N/2021', 'LMT', 0, 18),
(1483, 2024, 'BI.158/N/2021', 'KBK', 0, 18),
(1482, 2024, 'BI.158/N/2021', 'PRP', 0, 18),
(1481, 2024, 'BI.158/N/2021', 'PLG', 0, 18),
(1480, 2024, 'BI.25/U/2024', 'LMT', 0, 18),
(1478, 2024, 'BI.25/U/2024', 'PRP', 0, 18),
(1477, 2024, 'BI.25/U/2024', 'PLG', 0, 18),
(1476, 2024, 'BI.141/U/2022', 'LMT', 0, 18),
(1475, 2024, 'BI.141/U/2022', 'KBK', 0, 18),
(1474, 2024, 'BI.141/U/2022', 'PRP', 0, 18),
(1473, 2024, 'BI.141/U/2022', 'PLG', 0, 18),
(1472, 2024, 'BI.69/N/2022', 'LMT', 0, 18),
(1471, 2024, 'BI.69/N/2022', 'KBK', 0, 18),
(1470, 2024, 'BI.69/N/2022', 'PRP', 0, 18),
(1469, 2024, 'BI.69/N/2022', 'PLG', 0, 18),
(1468, 2024, 'BI.199/N/2023', 'LMT', 0, 18),
(1467, 2024, 'BI.199/N/2023', 'KBK', 0, 18),
(1466, 2024, 'BI.199/N/2023', 'PRP', 0, 18),
(1465, 2024, 'BI.199/N/2023', 'PLG', 0, 18),
(1464, 2024, 'BI.261/N/2024', 'LMT', 0, 18),
(1463, 2024, 'BI.261/N/2024', 'KBK', 0, 18),
(1462, 2024, 'BI.261/N/2024', 'PRP', 0, 18),
(1461, 2024, 'BI.261/N/2024', 'PLG', 0, 18),
(1460, 2025, 'BI.08/U/2024', 'PLG', 5, 17),
(1459, 2025, 'BI.08/U/2024', 'LMT', 5, 17),
(1458, 2025, 'BI.08/U/2024', 'KLB', 5, 17),
(1457, 2025, 'BI.08/U/2024', 'PRP', 5, 17),
(1456, 2025, 'BI.194/U/2022', 'PLG', 0, 17),
(1454, 2025, 'BI.194/U/2022', 'KLB', 0, 17),
(1455, 2025, 'BI.194/U/2022', 'LMT', 0, 17),
(1453, 2025, 'BI.194/U/2022', 'PRP', 0, 17),
(1451, 2025, 'BI.112/N/2024', 'LMT', 0, 17),
(1452, 2025, 'BI.112/N/2024', 'PLG', 0, 17),
(1450, 2025, 'BI.112/N/2024', 'KLB', 0, 17),
(1449, 2025, 'BI.112/N/2024', 'PRP', 0, 17),
(1448, 2025, 'BI.283/N/2023', 'PLG', 4, 17),
(1447, 2025, 'BI.283/N/2023', 'LMT', 4, 17),
(1446, 2025, 'BI.283/N/2023', 'KLB', 4, 17),
(1445, 2025, 'BI.283/N/2023', 'PRP', 4, 17),
(1444, 2025, 'BI.270/N/2023', 'PLG', 0, 17),
(1443, 2025, 'BI.270/N/2023', 'LMT', 0, 17),
(1442, 2025, 'BI.270/N/2023', 'KLB', 0, 17),
(1441, 2025, 'BI.270/N/2023', 'PRP', 0, 17),
(1440, 2025, 'BI.272/N/2024', 'PLG', 0, 17),
(1439, 2025, 'BI.272/N/2024', 'LMT', 0, 17),
(1438, 2025, 'BI.272/N/2024', 'KLB', 0, 17),
(1437, 2025, 'BI.272/N/2024', 'PRP', 0, 17),
(1436, 2025, 'BI. 154/U/2021', 'PLG', 9, 17),
(1435, 2025, 'BI. 154/U/2021', 'LMT', 9, 17),
(1434, 2025, 'BI. 154/U/2021', 'KLB', 9, 17),
(1433, 2025, 'BI. 154/U/2021', 'PRP', 9, 17),
(1432, 2025, 'BI.158/N/2021', 'PLG', 0, 17),
(1431, 2025, 'BI.158/N/2021', 'LMT', 0, 17),
(1430, 2025, 'BI.158/N/2021', 'KLB', 0, 17),
(1429, 2025, 'BI.158/N/2021', 'PRP', 0, 17),
(1428, 2025, 'BI.25/U/2024', 'PLG', 0, 17),
(1427, 2025, 'BI.25/U/2024', 'LMT', 0, 17),
(1426, 2025, 'BI.25/U/2024', 'KLB', 0, 17),
(1425, 2025, 'BI.25/U/2024', 'PRP', 0, 17),
(1424, 2025, 'BI.141/U/2022', 'PLG', 0, 17),
(1423, 2025, 'BI.141/U/2022', 'LMT', 0, 17),
(1422, 2025, 'BI.141/U/2022', 'KLB', 0, 17),
(1421, 2025, 'BI.141/U/2022', 'PRP', 0, 17),
(1420, 2025, 'BI.69/N/2022', 'PLG', 7, 17),
(1419, 2025, 'BI.69/N/2022', 'LMT', 7, 17),
(1418, 2025, 'BI.69/N/2022', 'KLB', 7, 17),
(1417, 2025, 'BI.69/N/2022', 'PRP', 7, 17),
(1416, 2025, 'BI.199/N/2023', 'PLG', 0, 17),
(1415, 2025, 'BI.199/N/2023', 'LMT', 0, 17),
(1414, 2025, 'BI.199/N/2023', 'KLB', 0, 17),
(1413, 2025, 'BI.199/N/2023', 'PRP', 0, 17),
(1412, 2025, 'BI.261/N/2024', 'PLG', 0, 17),
(1411, 2025, 'BI.261/N/2024', 'LMT', 0, 17),
(1410, 2025, 'BI.261/N/2024', 'KLB', 0, 17),
(1400, 2025, 'BI.112/N/2024', 'LM', 10, 19),
(1395, 2025, 'BI.283/N/2023', 'KB', 9, 19),
(1396, 2025, 'BI.283/N/2023', 'LM', 10, 19),
(1381, 2025, 'BI. 154/U/2021', 'PL', 8, 19),
(1365, 2025, 'BI.69/N/2022', 'PL', 8, 19),
(1366, 2025, 'BI.69/N/2022', 'PP', 10, 19),
(1367, 2025, 'BI.69/N/2022', 'KB', 10, 19),
(1368, 2025, 'BI.69/N/2022', 'LM', 10, 19),
(1369, 2025, 'BI.141/U/2022', 'PL', 10, 19),
(1370, 2025, 'BI.141/U/2022', 'PP', 9, 19),
(1371, 2025, 'BI.141/U/2022', 'KB', 9, 19),
(1372, 2025, 'BI.141/U/2022', 'LM', 10, 19),
(1373, 2025, 'BI.25/U/2024', 'PL', 10, 19),
(1374, 2025, 'BI.25/U/2024', 'PP', 10, 19),
(1375, 2025, 'BI.25/U/2024', 'KB', 10, 19),
(1376, 2025, 'BI.25/U/2024', 'LM', 10, 19),
(1377, 2025, 'BI.158/N/2021', 'PL', 9, 19),
(1409, 2025, 'BI.261/N/2024', 'PRP', 0, 17),
(1408, 2025, 'BI.08/U/2024', 'LM', 10, 19),
(1407, 2025, 'BI.08/U/2024', 'KB', 9, 19),
(1406, 2025, 'BI.08/U/2024', 'PP', 9, 19),
(1405, 2025, 'BI.08/U/2024', 'PL', 10, 19),
(1404, 2025, 'BI.194/U/2022', 'LM', 10, 19),
(1403, 2025, 'BI.194/U/2022', 'KB', 9, 19),
(1402, 2025, 'BI.194/U/2022', 'PP', 10, 19),
(1401, 2025, 'BI.194/U/2022', 'PL', 9, 19),
(1399, 2025, 'BI.112/N/2024', 'KB', 10, 19),
(1398, 2025, 'BI.112/N/2024', 'PP', 9, 19),
(1397, 2025, 'BI.112/N/2024', 'PL', 10, 19),
(1394, 2025, 'BI.283/N/2023', 'PP', 10, 19),
(1393, 2025, 'BI.283/N/2023', 'PL', 9, 19),
(1392, 2025, 'BI.270/N/2023', 'LM', 10, 19),
(1391, 2025, 'BI.270/N/2023', 'KB', 8, 19),
(1390, 2025, 'BI.270/N/2023', 'PP', 9, 19),
(1389, 2025, 'BI.270/N/2023', 'PL', 10, 19),
(1388, 2025, 'BI.272/N/2024', 'LM', 10, 19),
(1387, 2025, 'BI.272/N/2024', 'KB', 9, 19),
(1386, 2025, 'BI.272/N/2024', 'PP', 10, 19),
(1385, 2025, 'BI.272/N/2024', 'PL', 9, 19),
(1384, 2025, 'BI. 154/U/2021', 'LM', 10, 19),
(1383, 2025, 'BI. 154/U/2021', 'KB', 8, 19),
(1382, 2025, 'BI. 154/U/2021', 'PP', 9, 19),
(1380, 2025, 'BI.158/N/2021', 'LM', 10, 19),
(1379, 2025, 'BI.158/N/2021', 'KB', 10, 19),
(1378, 2025, 'BI.158/N/2021', 'PP', 9, 19),
(1364, 2025, 'BI.199/N/2023', 'LM', 10, 19),
(1363, 2025, 'BI.199/N/2023', 'KB', 9, 19),
(1362, 2025, 'BI.199/N/2023', 'PP', 9, 19),
(1361, 2025, 'BI.199/N/2023', 'PL', 10, 19),
(1360, 2025, 'BI.261/N/2024', 'LM', 10, 19),
(1359, 2025, 'BI.261/N/2024', 'KB', 9, 19),
(1358, 2025, 'BI.261/N/2024', 'PP', 8, 19),
(1357, 2025, 'BI.261/N/2024', 'PL', 10, 19);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_rel_kriteria`
--

CREATE TABLE `tb_rel_kriteria` (
  `ID` int(11) NOT NULL,
  `tahun` year(4) DEFAULT NULL,
  `ID1` varchar(16) DEFAULT NULL,
  `ID2` varchar(16) DEFAULT NULL,
  `nilai` double DEFAULT NULL,
  `id_periode` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_rel_kriteria`
--

INSERT INTO `tb_rel_kriteria` (`ID`, `tahun`, `ID1`, `ID2`, `nilai`, `id_periode`) VALUES
(1085, 2026, 'PLG', 'PLG', 1, 20),
(1084, 2026, 'LM26', 'PLG', 7, 20),
(1083, 2026, 'PLG', 'PLG', 1, 20),
(1082, 2026, 'PLG', 'LM26', 0.142857142, 20),
(1081, 2026, 'LM26', 'LM26', 1, 20),
(1080, 2026, 'LM26', 'LM26', 1, 20),
(1079, 2024, 'LMT', 'PLG', 1, 18),
(1078, 2024, 'KBK', 'PLG', 1, 18),
(1077, 2024, 'PRP', 'PLG', 1, 18),
(1076, 2024, 'PLG', 'PLG', 1, 18),
(1075, 2024, 'PLG', 'LMT', 1, 18),
(1074, 2024, 'PLG', 'KBK', 1, 18),
(1073, 2024, 'PLG', 'PRP', 1, 18),
(1072, 2024, 'PLG', 'PLG', 1, 18),
(1071, 2024, 'LMT', 'PRP', 1, 18),
(1070, 2024, 'KBK', 'PRP', 1, 18),
(1069, 2024, 'PRP', 'PRP', 1, 18),
(1068, 2024, 'PRP', 'LMT', 1, 18),
(1067, 2024, 'PRP', 'KBK', 1, 18),
(1066, 2024, 'PRP', 'PRP', 1, 18),
(1065, 2024, 'LMT', 'KBK', 1, 18),
(1064, 2024, 'KBK', 'KBK', 1, 18),
(1063, 2024, 'KBK', 'LMT', 1, 18),
(1062, 2024, 'KBK', 'KBK', 1, 18),
(1061, 2024, 'LMT', 'LMT', 1, 18),
(1060, 2024, 'LMT', 'LMT', 1, 18),
(1059, 2025, 'PLG', 'PRP', 1, 17),
(1058, 2025, 'LMT', 'PRP', 1, 17),
(1057, 2025, 'KLB', 'PRP', 1, 17),
(1056, 2025, 'PRP', 'PRP', 1, 17),
(1055, 2025, 'PRP', 'PLG', 1, 17),
(1054, 2025, 'PRP', 'LMT', 1, 17),
(1053, 2025, 'PRP', 'KLB', 1, 17),
(1052, 2025, 'PRP', 'PRP', 1, 17),
(1051, 2025, 'PLG', 'KLB', 1, 17),
(1050, 2025, 'LMT', 'KLB', 1, 17),
(1049, 2025, 'KLB', 'KLB', 1, 17),
(1048, 2025, 'KLB', 'PLG', 1, 17),
(1047, 2025, 'KLB', 'LMT', 1, 17),
(1046, 2025, 'KLB', 'KLB', 1, 17),
(1045, 2025, 'PLG', 'LMT', 1, 17),
(1044, 2025, 'LMT', 'LMT', 1, 17),
(1043, 2025, 'LMT', 'PLG', 1, 17),
(1042, 2025, 'LMT', 'LMT', 1, 17),
(1041, 2025, 'PLG', 'PLG', 1, 17),
(1040, 2025, 'PLG', 'PLG', 1, 17),
(1039, 2025, 'LM', 'PL', 7, 19),
(1038, 2025, 'KB', 'PL', 5, 19),
(1037, 2025, 'PP', 'PL', 3, 19),
(1036, 2025, 'PL', 'PL', 1, 19),
(1035, 2025, 'PL', 'LM', 0.142857142, 19),
(1034, 2025, 'PL', 'KB', 0.2, 19),
(1033, 2025, 'PL', 'PP', 0.333333333, 19),
(1032, 2025, 'PL', 'PL', 1, 19),
(1031, 2025, 'LM', 'PP', 5, 19),
(1030, 2025, 'KB', 'PP', 3, 19),
(1029, 2025, 'PP', 'PP', 1, 19),
(1028, 2025, 'PP', 'LM', 0.2, 19),
(1027, 2025, 'PP', 'KB', 0.333333333, 19),
(1026, 2025, 'PP', 'PP', 1, 19),
(1025, 2025, 'LM', 'KB', 3, 19),
(1024, 2025, 'KB', 'KB', 1, 19),
(1023, 2025, 'KB', 'LM', 0.333333333, 19),
(1022, 2025, 'KB', 'KB', 1, 19),
(1021, 2025, 'LM', 'LM', 1, 19),
(1020, 2025, 'LM', 'LM', 1, 19),
(1019, 2025, 'a', 'b', 1, 16),
(1018, 2025, 'b', 'b', 1, 16),
(1017, 2025, 'b', 'a', 1, 16),
(1016, 2025, 'b', 'b', 1, 16),
(1015, 2025, 'a', 'a', 1, 16),
(1014, 2025, 'a', 'a', 1, 16);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_user`
--

CREATE TABLE `tb_user` (
  `user` varchar(16) DEFAULT NULL,
  `pass` varchar(16) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_user`
--

INSERT INTO `tb_user` (`user`, `pass`) VALUES
('admin', 'ADMIN');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_alternatif`
--
ALTER TABLE `tb_alternatif`
  ADD PRIMARY KEY (`id_alternatif`),
  ADD KEY `id_periode` (`id_periode`);

--
-- Indeks untuk tabel `tb_kriteria`
--
ALTER TABLE `tb_kriteria`
  ADD PRIMARY KEY (`kode_kriteria`,`tahun`),
  ADD KEY `fk_kriteria_periode` (`id_periode`);

--
-- Indeks untuk tabel `tb_periode`
--
ALTER TABLE `tb_periode`
  ADD PRIMARY KEY (`id_periode`);

--
-- Indeks untuk tabel `tb_rel_alternatif`
--
ALTER TABLE `tb_rel_alternatif`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `fk_relalt_periode` (`id_periode`);

--
-- Indeks untuk tabel `tb_rel_kriteria`
--
ALTER TABLE `tb_rel_kriteria`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `fk_relkrit_periode` (`id_periode`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_alternatif`
--
ALTER TABLE `tb_alternatif`
  MODIFY `id_alternatif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT untuk tabel `tb_periode`
--
ALTER TABLE `tb_periode`
  MODIFY `id_periode` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `tb_rel_alternatif`
--
ALTER TABLE `tb_rel_alternatif`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1578;

--
-- AUTO_INCREMENT untuk tabel `tb_rel_kriteria`
--
ALTER TABLE `tb_rel_kriteria`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1096;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
