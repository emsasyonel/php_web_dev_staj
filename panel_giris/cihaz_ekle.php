<?php include "../baglanti_sql.php"; ?>
<?php
ob_start();
session_start();

?>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="Admin Panel" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<link rel="stylesheet" href="css/plugins/bootstrap-grid.css">
<link rel="stylesheet" href="css/plugins/font-awesome.min.css">
<link rel="stylesheet" href="css/plugins/swiper.min.css">
<link rel="stylesheet" href="css/style.css">
 <style>
  body{
    background-color: black;
  }
</style> 
<title>3.NESİL ADMİN CİHAZ EKLEME</title>
</head>
<body>
<div class="mil-wrapper">
  <section class="mil-contact mil-gradient-bg mil-p-120-0">
    <div class="mil-deco mil-deco-accent" style="top: 0; right: 10%;"></div>
    <div class="container">
      <h2 style="color: white;" class="mil-light mil-mb-90">Ürün  <span class="mil-accent">Ekle</span> <a href="../panel_giris/index.php" class="btn btn-primary btn-icon-xxs"><i class="fa-solid fa-house-chimney"></i> Anasayfa</a></h2>
      <form method="post">
        <div class="row">
          <div class="col-lg-6">
        
<?php 
if (isset($_POST['cihaz_ekle'])) {
    $firma = mysqli_real_escape_string($baglanti, $_POST['firma']);
    $model = mysqli_real_escape_string($baglanti, $_POST['model']);
    $cins = mysqli_real_escape_string($baglanti, $_POST['cins']);
    $seri_numarasi = mysqli_real_escape_string($baglanti, $_POST['seri_numarasi']);
    $random_numara = mysqli_real_escape_string($baglanti, $_POST['random_numara']);
    $marka = mysqli_real_escape_string($baglanti, $_POST['marka']);
    $genel_bilgi = mysqli_real_escape_string($baglanti, $_POST['genel_bilgi']);
    $durum = mysqli_real_escape_string($baglanti, $_POST['durum']);
    $ozellik = mysqli_real_escape_string($baglanti, $_POST['ozellik']);
    $surucu_linki = mysqli_real_escape_string($baglanti, $_POST['surucu_linki']);
    $kullanim_klavuzu_adi = mysqli_real_escape_string($baglanti, $_POST['kullanim_klavuzu_adi']);
    $kullanim_klavuzu_yolu = mysqli_real_escape_string($baglanti, $_POST['kullanim_klavuzu_yolu']);
    $detay = mysqli_real_escape_string($baglanti, $_POST['detay']);
    $adres = mysqli_real_escape_string($baglanti, $_POST['adres']);
    $telefon = mysqli_real_escape_string($baglanti, $_POST['telefon']);
    $tarih = mysqli_real_escape_string($baglanti, $_POST['tarih']);

    $query = "INSERT INTO cihaz_takip(SN, T_NO, DURUM, MARKA, MODEL, OZELLIK, TARIH, genel_bilgi, firma_adi, adress, telefon, link, dosya_adi, dosya_yolu, detay, cins) ";
    $query .= "VALUES( '{$seri_numarasi}', '{$random_numara}', '{$durum}', '{$marka}', '{$model}', '{$ozellik}','{$tarih}','{$genel_bilgi}','{$firma}','{$adres}','{$telefon}','{$surucu_linki}','{$kullanim_klavuzu_adi}','{$kullanim_klavuzu_yolu}', '{$detay}','{$cins}')";

    $create_cihaz_query = mysqli_query($baglanti, $query);
    header("Location: ../panel_giris/index.php");
    if (!$create_cihaz_query) {
        die("Sorgu başarısız oldu: " . mysqli_error($baglanti));
    }
}
?>
            
        

          <div class="mil-input-frame mil-mb-30">
            <form action="" method="post">
          <label style="color: white;" for="title">Firma</label>

<select name="firma" id="firma" onchange="updateSeriNumarasi()">
    <option value=''>Aşağıdakilerden Birini Seçiniz</option>
    <?php 
        $query = "SELECT * FROM cihaz_ekle";
        $select_query = mysqli_query($baglanti, $query);

        while ($row = mysqli_fetch_array($select_query)) {
            $sirket_ismi = $row["sirket_ismi"];
            $sirket_kod = $row['sirket_kod'];
            echo "<option value='{$sirket_ismi}' data-kod='{$sirket_kod}'>{$sirket_ismi}</option>";
        }
    ?>
</select>

 <br><br><br>
<label style="color: white;" for="title">Model</label>

<select name="model" id="model" onchange="updateSeriNumarasi()">
    <option value=''>Aşağıdakilerden Birini Seçiniz</option>
    <?php 
        $query = "SELECT * FROM cihaz_ekle";
        $select_query = mysqli_query($baglanti, $query);

        while ($row = mysqli_fetch_array($select_query)) {
            $cihaz_modeli = $row["cihaz_modeli"];
            $model_kod = $row['model_kod'];
            echo "<option value='{$cihaz_modeli}' data-kod='{$model_kod}'>{$cihaz_modeli}</option>";
        }
    ?>
</select>

<br><br><br>
<label style="color: white;" for="title">Cinsi</label>

<select name="cins" id="marka" onchange="updateSeriNumarasi()">
    <option value=''>Aşağıdakilerden Birini Seçiniz</option>
    <?php 
        $query = "SELECT * FROM cihaz_ekle";
        $select_query = mysqli_query($baglanti, $query);

        while ($row = mysqli_fetch_array($select_query)) {
            $cinsi = $row["cinsi"];
            $cins_kod = $row['cins_kod'];
            echo "<option value='{$cinsi}' data-kod='{$cins_kod}'>{$cinsi}</option>";
        }
    ?>
</select>
            

            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="seri_numarasi">Seri Numarası</label>    
              <input type="text" class="form-control" id="seri_numarasi" name="seri_numarasi" readonly>
            </div>
            
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="random_numara">Random 4 Haneli Numara (T_NO)</label>    
              <input type="text" class="form-control" name="random_numara">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="random_numara">Marka</label>    
              <input type="text" class="form-control" name="marka">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Durum</label>    
              <input type="text" class="form-control" name="durum">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Genel Bilgi</label>    
              <input type="text" class="form-control" name="genel_bilgi">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Özellik</label>    
              <input type="text" class="form-control" name="ozellik">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Sürücü Linki</label>    
              <input type="text" class="form-control" name="surucu_linki">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Kullanım Klavuzu Adı</label>    
              <input type="text" class="form-control" name="kullanim_klavuzu_adi">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Kullanım Klavuzu Yolu</label>    
              <input type="text" class="form-control" name="kullanim_klavuzu_yolu">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Detay</label>    
              <input type="text" class="form-control" name="detay">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Adres</label>    
              <input type="text" class="form-control" name="adres">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Telefon</label>    
              <input type="text" class="form-control" name="telefon">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="tarih">Kayıt Tarihi</label>    
              <input type="date" class="form-control" name="tarih">
            </div>

          </div>
          <br>
          <div class="col-12">
            <button name="cihaz_ekle" type="submit" class="btn btn-primary"><span>Ekle</span></button>
          </div>
        </div>
      </form>
    </div>
  </section>
  <footer class="mil-dark-bg"> <img src="../img/deco/map.png" alt="background" class="mil-footer-bg">
    <div class="mil-footer-bottom">
      <div class="container">
        <p class="mil-text-sm mil-light">© 3.NESİL 2023</p>
        <p class="mil-text-sm mil-light"></p>
        <p class="mil-text-sm mil-light">Tüm hakkı saklıdır</p>
      </div>
    </div>
  </footer>
  <div class="row align-items-center justify-content-between mil-mb-90">
    <div class="col-xl-6">
      <h2>3.NESİL<span class="mil-accent"> Cihaz Ekleme Paneli</span></h2>
    </div>
    <div class="col-xl-5">
      <p>Görünür web sitesi admin paneli giriş sayfası. Bu sayfadan sonra yapacağınız tüm değişikliler sitede yayınlanacaktır. Değişiklikleri yaptıktan ve kaydetmeden önce lütfen kontrol ediniz.</p>
    </div>
  </div>
</div>

<script src="js/plugins/jquery.min.js"></script> 
<script src="js/plugins/swiper.min.js"></script> 
<script src="js/main.js"></script> 
<script src="js/forms.js"></script>

<script>
function updateSeriNumarasi() {
  var firmaElement = document.getElementById('firma');
  var modelElement = document.getElementById('model');
  var cinsElement = document.getElementById('marka');

  var firmaKod = firmaElement.options[firmaElement.selectedIndex].getAttribute('data-kod');
  var modelKod = modelElement.options[modelElement.selectedIndex].getAttribute('data-kod');
  var cinsKod = cinsElement.options[cinsElement.selectedIndex].getAttribute('data-kod');

  if (firmaKod && modelKod && cinsKod) {
    var randomNum = Math.floor(100000 + Math.random() * 900000);
    document.getElementById('seri_numarasi').value = firmaKod + modelKod + cinsKod + randomNum;
  }
}
</script>

</body>
</html>

