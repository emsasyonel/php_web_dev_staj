-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 01 Ağu 2024, 10:16:14
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `ucnesil`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `calisan`
--

CREATE TABLE `calisan` (
  `id` int(11) NOT NULL,
  `calisan` varchar(250) NOT NULL,
  `mail` varchar(250) NOT NULL,
  `telefon` varchar(50) NOT NULL,
  `konum` varchar(250) NOT NULL,
  `departman` varchar(250) NOT NULL,
  `uzmanlik` varchar(500) NOT NULL,
  `resim1` varchar(500) NOT NULL,
  `resim2` varchar(500) NOT NULL,
  `resim3` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `calisan`
--

INSERT INTO `calisan` (`id`, `calisan`, `mail`, `telefon`, `konum`, `departman`, `uzmanlik`, `resim1`, `resim2`, `resim3`) VALUES
(1, 'Mesut AKÇAY', 'mesut.akcay@3nesil.com', '5435450917', '3.NESİL CIO', 'YÖNETİM', 'BİLİŞİM UZMANI', 'img/pers/mesut.png', '', '');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cihazdosya`
--

CREATE TABLE `cihazdosya` (
  `id` int(11) NOT NULL,
  `dosyaadi` varchar(500) NOT NULL,
  `detay` varchar(1000) NOT NULL,
  `dosyayolu` varchar(1000) NOT NULL,
  `cihazid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cihaz_takip`
--

CREATE TABLE `cihaz_takip` (
  `id` int(11) NOT NULL,
  `FIRMA` varchar(250) NOT NULL,
  `SN` varchar(250) NOT NULL,
  `T_NO` varchar(250) NOT NULL,
  `ADRES` text NOT NULL,
  `DURUM1` varchar(250) NOT NULL,
  `DURUM2` varchar(250) NOT NULL,
  `DURUM3` varchar(250) NOT NULL,
  `DURUM4` varchar(250) NOT NULL,
  `G_NO` varchar(250) NOT NULL,
  `K_TARIH` date NOT NULL,
  `MARKA` varchar(250) NOT NULL,
  `MODEL` varchar(250) NOT NULL,
  `OZELLIK` text NOT NULL,
  `TARIH` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `cihaz_takip`
--

INSERT INTO `cihaz_takip` (`id`, `FIRMA`, `SN`, `T_NO`, `ADRES`, `DURUM1`, `DURUM2`, `DURUM3`, `DURUM4`, `G_NO`, `K_TARIH`, `MARKA`, `MODEL`, `OZELLIK`, `TARIH`) VALUES
(0, '3nesil', '123456', '123456', 'deneme adresi', 'durum1', '', '', '', '123456', '2024-07-01', 'marka', 'model', 'özellik', '2024-07-02'),
(1, '3nesil', '123456', '123456', 'deneme adresi', 'durum12', 'rtest', '', '', '123456', '2024-07-01', 'marka', 'model', 'özellik', '2024-07-02');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `dosya`
--

CREATE TABLE `dosya` (
  `ID` int(11) NOT NULL,
  `baslik` varchar(250) NOT NULL,
  `alt_baslik` varchar(500) NOT NULL,
  `aciklama` text NOT NULL,
  `dosya_yolu` varchar(500) NOT NULL,
  `resim` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `firma`
--

CREATE TABLE `firma` (
  `id` int(11) NOT NULL,
  `firma_adi` varchar(250) NOT NULL,
  `adres` text NOT NULL,
  `telefon` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `klavuz`
--

CREATE TABLE `klavuz` (
  `id` int(11) NOT NULL,
  `dosyaadi` varchar(1000) NOT NULL,
  `dosyayolu` varchar(1000) NOT NULL,
  `detay` text NOT NULL,
  `cihazid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanici`
--

CREATE TABLE `kullanici` (
  `id` int(11) NOT NULL,
  `kuad` varchar(250) NOT NULL,
  `sifre` varchar(500) NOT NULL,
  `isim` varchar(250) NOT NULL,
  `mail` varchar(250) NOT NULL,
  `konum` varchar(250) NOT NULL,
  `saat` time NOT NULL,
  `tarih` date NOT NULL,
  `hata` varchar(10) NOT NULL,
  `resim` varchar(500) NOT NULL,
  `yetki` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `kullanici`
--

INSERT INTO `kullanici` (`id`, `kuad`, `sifre`, `isim`, `mail`, `konum`, `saat`, `tarih`, `hata`, `resim`, `yetki`) VALUES
(0, 'admin', 'a', 'Mesut AKÇAY', 'mesut_akcay@hotmail.com', 'CIO', '00:00:00', '0000-00-00', '', '../img/pers/mesut.png', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `mail_list`
--

CREATE TABLE `mail_list` (
  `id` int(11) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `ip` text NOT NULL,
  `kontrol` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `mail_list`
--

INSERT INTO `mail_list` (`id`, `mail`, `ip`, `kontrol`) VALUES
(1, 'mesut_akcay@hotmail.com', '91.93.48.188 - 07.11.2023 17:40:42', 1),
(2, 'mesut.akcay@3nesil.com.tr', '91.93.48.188-07.11.2023 17:44:52', 1),
(3, 'hasan88disbudak@gmail.com', '176.30.234.115-28.11.2023 19:17:59', 1),
(4, 'hasan196588disbudak@gmail.com', '176.30.234.115-28.11.2023 19:19:59', 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `projeler`
--

CREATE TABLE `projeler` (
  `id` int(11) NOT NULL,
  `baslik` varchar(250) NOT NULL,
  `altbaslik` varchar(500) NOT NULL,
  `aciklama` text NOT NULL,
  `baslangictarihi` date NOT NULL,
  `bitistarihi` date NOT NULL,
  `personel` varchar(250) NOT NULL,
  `resim` varchar(500) NOT NULL,
  `resim1` varchar(500) NOT NULL,
  `resim2` varchar(500) NOT NULL,
  `tarih` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `projeler`
--

INSERT INTO `projeler` (`id`, `baslik`, `altbaslik`, `aciklama`, `baslangictarihi`, `bitistarihi`, `personel`, `resim`, `resim1`, `resim2`, `tarih`) VALUES
(1, 'NAMSAL AŞ', 'Namsal Bilgi İşlem Odası Toparlanması', 'bİlgi işlem odası toparlanması', '2023-12-30', '2023-12-30', 'ORHAN AÇIKYÜREK - MESUT AKÇAY', 'img/photo/namsal_1.jpg', '', '', '2024-02-05'),
(2, 'Orhangazi Koop Yeni Depo', 'Orhangazi koop yeni depo kamera sistemi yapımı', 'Orhangazi koop yeni depo fiber alt yapı ve 36 kamera sistemi ile elektrik tesisatı kurulumu tamamlanmıştır.', '2023-12-10', '2023-12-15', 'Orhan AÇIKYÜREK- KAZIM DEMİREL', 'img/photo/koop_1.jpg', 'img/photo/koop_2.jpg', 'img/photo/koop_3.jpg', '2024-02-05'),
(3, 'FORVIA PLC Sistemi', 'FORVIA Isıtıcı PLC sistemi Kurulumu', 'Fabrika içerisinde bulunan ısıtıcıların tek merkezden kontrolü için PLC sistemi ve panosunun toplaması', '2023-06-04', '2023-06-22', 'Orhan AÇIKYÜREK', 'img/photo/forvia_1.jpg', 'img/photo/forvia_1.jpg', 'img/photo/forvia_1.jpg', '2024-02-05');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `promosyon`
--

CREATE TABLE `promosyon` (
  `ID` int(11) NOT NULL,
  `TARIH` varchar(25) NOT NULL,
  `IP` varchar(30) NOT NULL,
  `promosyon` varchar(50) CHARACTER SET utf8 COLLATE utf8_turkish_ci NOT NULL,
  `KOD` varchar(15) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Tablo döküm verisi `promosyon`
--

INSERT INTO `promosyon` (`ID`, `TARIH`, `IP`, `promosyon`, `KOD`) VALUES
(1, '27.06.2024 17:17:10', '195.175.104.130', 'BROSUR', '728752002746739'),
(2, '26.06.2024 12:21:42', '195.175.104.130', 'BROSUR', '915692660971670'),
(3, '27.06.2024 17:17:07', '195.175.104.130', 'BLOKNOT', '433723540593857'),
(4, '27.06.2024 17:17:10', '195.175.104.130', 'BLOKNOT', '248234045659849'),
(5, '27.06.2024 17:17:10', '195.175.104.130', 'BROSUR', '728752002746739'),
(6, '26.06.2024 12:21:42', '195.175.104.130', 'BROSUR', '915692660971670'),
(7, '27.06.2024 17:17:07', '195.175.104.130', 'BLOKNOT', '433723540593857'),
(8, '27.06.2024 17:17:10', '195.175.104.130', 'BLOKNOT', '248234045659849');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tecrube`
--

CREATE TABLE `tecrube` (
  `id` int(11) NOT NULL,
  `baslik` int(11) NOT NULL,
  `alt_baslik` varchar(500) NOT NULL,
  `aciklama` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `tecrube`
--

INSERT INTO `tecrube` (`id`, `baslik`, `alt_baslik`, `aciklama`) VALUES
(1, 1, 'deneme alt başlığı', 'açıklama'),
(2, 2, 'IT HIZMETLERI 2023', 'AÇIKLAMAM'),
(3, 2, 'IT KABLOLAMA 2020', 'AÇIKLAMA');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tecrube_baslik`
--

CREATE TABLE `tecrube_baslik` (
  `id` int(11) NOT NULL,
  `baslik` varchar(500) NOT NULL,
  `slogan` varchar(500) NOT NULL,
  `aciklama` text NOT NULL,
  `id_tab` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `tecrube_baslik`
--

INSERT INTO `tecrube_baslik` (`id`, `baslik`, `slogan`, `aciklama`, `id_tab`) VALUES
(1, 'YAZILIM', 'Yazılım konusunda yardım ederiz', 'deneme açıklaması', 'tab1'),
(2, 'IT HİZMETLERİ', 'IT HİZMETLERİ', 'DENEME Açıklama', 'tab2'),
(3, 'GÜVENLİK KAMERASI VE PROJELER', 'GÜVENLİK KAMERASI VE PROJELER', 'DENEME AÇIKLAMA', 'tab3'),
(4, 'FIBER', 'FIBER', 'fiberci', 'tab4'),
(5, 'SU TESİSATI', 'SUCU', 'açıklma', 'tab5');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yapilan_isler`
--

CREATE TABLE `yapilan_isler` (
  `ID` int(11) NOT NULL,
  `TARIH` date NOT NULL,
  `SAAT` time NOT NULL,
  `BASLIK` varchar(500) NOT NULL,
  `ALT_BASLIK` varchar(1000) NOT NULL,
  `DETAY` text NOT NULL,
  `PERSONEL` varchar(1000) NOT NULL,
  `BAS_TARIH` date NOT NULL,
  `BIT_TARIH` date NOT NULL,
  `ACIKLAMA` text NOT NULL,
  `DURUM` varchar(100) NOT NULL,
  `RESIM1` varchar(500) NOT NULL,
  `R1ACIKLAMA` text NOT NULL,
  `RESIM2` varchar(500) NOT NULL,
  `R2ACIKLAMA` text NOT NULL,
  `SONUC` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yi_analiz`
--

CREATE TABLE `yi_analiz` (
  `ID` int(11) NOT NULL,
  `YIID` int(11) NOT NULL,
  `AN_ICON` varchar(500) NOT NULL,
  `AN_YAZI` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yi_durum`
--

CREATE TABLE `yi_durum` (
  `ID` int(11) NOT NULL,
  `YIID` int(11) NOT NULL,
  `DURUM` varchar(500) NOT NULL,
  `DURUM_OK` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yi_sonuc`
--

CREATE TABLE `yi_sonuc` (
  `ID` int(11) NOT NULL,
  `YIID` int(11) NOT NULL,
  `SN_ICO` varchar(500) NOT NULL,
  `SN_YAZI` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `calisan`
--
ALTER TABLE `calisan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Tablo için indeksler `cihazdosya`
--
ALTER TABLE `cihazdosya`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `cihaz_takip`
--
ALTER TABLE `cihaz_takip`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Tablo için indeksler `dosya`
--
ALTER TABLE `dosya`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `id` (`ID`);

--
-- Tablo için indeksler `firma`
--
ALTER TABLE `firma`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `klavuz`
--
ALTER TABLE `klavuz`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `kullanici`
--
ALTER TABLE `kullanici`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Tablo için indeksler `mail_list`
--
ALTER TABLE `mail_list`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `projeler`
--
ALTER TABLE `projeler`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Tablo için indeksler `tecrube`
--
ALTER TABLE `tecrube`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `tecrube_baslik`
--
ALTER TABLE `tecrube_baslik`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `yapilan_isler`
--
ALTER TABLE `yapilan_isler`
  ADD PRIMARY KEY (`ID`);

--
-- Tablo için indeksler `yi_analiz`
--
ALTER TABLE `yi_analiz`
  ADD PRIMARY KEY (`ID`);

--
-- Tablo için indeksler `yi_durum`
--
ALTER TABLE `yi_durum`
  ADD PRIMARY KEY (`ID`);

--
-- Tablo için indeksler `yi_sonuc`
--
ALTER TABLE `yi_sonuc`
  ADD PRIMARY KEY (`ID`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `calisan`
--
ALTER TABLE `calisan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `cihazdosya`
--
ALTER TABLE `cihazdosya`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `firma`
--
ALTER TABLE `firma`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `klavuz`
--
ALTER TABLE `klavuz`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `mail_list`
--
ALTER TABLE `mail_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `projeler`
--
ALTER TABLE `projeler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `tecrube`
--
ALTER TABLE `tecrube`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `tecrube_baslik`
--
ALTER TABLE `tecrube_baslik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `yapilan_isler`
--
ALTER TABLE `yapilan_isler`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `yi_analiz`
--
ALTER TABLE `yi_analiz`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `yi_durum`
--
ALTER TABLE `yi_durum`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `yi_sonuc`
--
ALTER TABLE `yi_sonuc`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
