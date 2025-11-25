<?php
$sunucu = "localhost";
$kullanici = "u0713942_3nesil";
$sifre = "NetNet@26124653";
$db = "u0713942_3nesil";
// Bağlantı Oluşturma
$baglanti = new mysqli($sunucu, $kullanici, $sifre, $db);
// Bağlantıyı kontrol etme
if ($baglanti->connect_error) {
  die("Bağlantı Hatası: " . $baglanti->connect_error);
}
?>