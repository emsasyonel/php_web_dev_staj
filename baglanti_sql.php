<?php
$sunucu = "localhost";
$kullanici = "root";
$sifre = "";
$db = "ucnesil";
// Bağlantı Oluşturma
$baglanti = new mysqli($sunucu, $kullanici, $sifre, $db);
// Bağlantıyı kontrol etme
if ($baglanti->connect_error) {
  die("Bağlantı Hatası: " . $baglanti->connect_error);
}
?>