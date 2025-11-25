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
    background-image: url('../img/deco/map.png');
    background-repeat: no-repeat;
    
  }
</style>
<title>3.NESİL ADMİN ÜRÜN DÜZENLEME</title>
</head>
<body>
<div class="mil-wrapper">
  <section class="mil-contact mil-gradient-bg mil-p-120-0">
    <div class="mil-deco mil-deco-accent" style="top: 0; right: 10%;"></div>
    <div class="container">
      <h2 style="color: white;" class="mil-light mil-mb-90">Ürünü  <span class="mil-accent">Düzenle</span> <a href="../panel_giris/index.php" class="btn btn-primary btn-icon-xxs"><i class="fa-solid fa-house-chimney"></i> Anasayfa</a></h2>
      <form method="post">
        <div class="row">
          <div class="col-lg-6">
        
<?php 

if(isset($_GET['edit_user'])){
  $the_product_id = $_GET['edit_user'];

  $query = "SELECT * FROM cihaz_takip WHERE id = $the_product_id";
  $select_product = mysqli_query($baglanti, $query);
  while($row = mysqli_fetch_assoc($select_product)){
    $id = $row['id'];
    $seri_numarasi = $row['SN'];
    $t_no = $row['T_NO'];
    $durum = $row['DURUM'];
    $marka = $row['MARKA'];
    $model = $row['MODEL'];
    $ozellik = $row['OZELLIK'];
    $tarih = $row['TARIH'];
    $genel_bilgi = $row['genel_bilgi'];
    $firma_adi = $row['firma_adi'];
    $adres = $row['adress'];
    $telefon = $row['telefon'];
    $link = $row['link'];
    $dosya_adi = $row['dosya_adi'];
    $dosya_yolu = $row['dosya_yolu'];
    $detay = $row['detay'];
    $cins = $row['cins'];
  }
}
if(isset($_POST['cihaz_duzenle'])){
  $firma = mysqli_real_escape_string($baglanti, $_POST['firma']);
  $seri_no = mysqli_real_escape_string($baglanti, $_POST['seri_numarasi']);
  $tno = mysqli_real_escape_string($baglanti, $_POST['random_numara']);
  $Durum = mysqli_real_escape_string($baglanti, $_POST['durum']);
  $Marka = mysqli_real_escape_string($baglanti, $_POST['marka']);
  $Model = mysqli_real_escape_string($baglanti, $_POST['model']);
  $Ozellik = mysqli_real_escape_string($baglanti, $_POST['ozellik']);
  $Tarih = mysqli_real_escape_string($baglanti, $_POST['tarih']);
  $Genel_bilgi = mysqli_real_escape_string($baglanti, $_POST['genel_bilgi']);
  $Adres = mysqli_real_escape_string($baglanti, $_POST['adres']);
  $Telefon = mysqli_real_escape_string($baglanti, $_POST['telefon']);
  $Link = mysqli_real_escape_string($baglanti, $_POST['surucu_linki']);
  $Dosya_adi = mysqli_real_escape_string($baglanti, $_POST['kullanim_klavuzu_adi']);
  $Dosya_yolu = mysqli_real_escape_string($baglanti, $_POST['kullanim_klavuzu_yolu']);
  $Detay = mysqli_real_escape_string($baglanti, $_POST['detay']);
  $Cins = mysqli_real_escape_string($baglanti, $_POST['cins']);

  $query = "UPDATE cihaz_takip SET ";
  $query .= "SN = '{$seri_no}', ";
  $query .= "T_NO = '{$tno}', ";
  $query .= "DURUM = '{$Durum}', ";
  $query .= "MARKA = '{$Marka}', ";
  $query .= "MODEL = '{$Model}', ";
  $query .= "OZELLIK = '{$Ozellik}', ";
  $query .= "TARIH = '{$Tarih}', ";
  $query .= "genel_bilgi = '{$Genel_bilgi}', ";
  $query .= "firma_adi = '{$firma}', ";
  $query .= "adress = '{$Adres}', ";
  $query .= "telefon = '{$Telefon}', ";
  $query .= "link = '{$Link}', ";
  $query .= "dosya_adi = '{$Dosya_adi}', ";
  $query .= "dosya_yolu = '{$Dosya_yolu}', ";
  $query .= "detay = '{$Detay}', ";
  $query .= "cins = '{$Cins}' ";
  $query .= "WHERE id = $the_product_id";

  $edit_product_query = mysqli_query($baglanti, $query);

  header("Location: ../panel_giris/view_all_product.php");
}


?>
            
        

          <div class="mil-input-frame mil-mb-30">
            <form action="" method="post">
            <div class="mil-input-frame mil-mb-30">
            <form action="" method="post">
            <label style="color: white;" for="title">Firma</label>

            <select name="firma" id="firma" onchange="updateSeriNumarasi()">
    <option value=''><?php echo $firma_adi ?></option>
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
    <option value=''><?php echo $model ?></option>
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
    <option value=''><?php echo $cins ?></option>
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
              <input type="text" class="form-control" value="<?php echo $seri_numarasi ?>" id="seri_numarasi" name="seri_numarasi" readonly>
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="random_numara">Random 4 Haneli Numara (T_NO)</label>    
              <input type="text" class="form-control" value="<?php echo $t_no; ?>" name="random_numara">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="random_numara">Marka</label>    
              <input type="text" class="form-control" value="<?php echo $marka ?>" name="marka">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Durum</label>    
              <input type="text" class="form-control" value="<?php echo $durum ?>" name="durum">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Genel Bilgi</label>    
              <input type="text" class="form-control" value="<?php echo $genel_bilgi; ?>" name="genel_bilgi">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Özellik</label>    
              <input type="text" class="form-control" value="<?php echo $ozellik; ?>" name="ozellik">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Sürücü Linki</label>    
              <input type="text" class="form-control" value="<?php echo $link; ?>" name="surucu_linki">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Kullanım Klavuzu Adı</label>    
              <input type="text" class="form-control" value="<?php echo $dosya_adi; ?>" name="kullanim_klavuzu_adi">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Kullanım Klavuzu Yolu</label>    
              <input type="text" class="form-control" value="<?php echo $dosya_yolu ?>" name="kullanim_klavuzu_yolu">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Detay</label>    
              <input type="text" class="form-control" value="<?php echo $detay; ?>" name="detay">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Adres</label>    
              <input type="text" class="form-control" value="<?php echo $adres; ?>" name="adres">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Telefon</label>    
              <input type="text" class="form-control" value="<?php echo $telefon; ?>" name="telefon">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="tarih">Kayıt Tarihi</label>    
              <input type="date" class="form-control" value="<?php echo $tarih ?>" name="tarih">
            </div>

          </div>
          <br>
          <div class="col-12">
            <button name="cihaz_duzenle" type="submit" class="btn btn-primary"><span>Düzenle</span></button>
          </div>
        </div>
      </form>
    </div>
  </section>
  <footer class="mil-dark-bg"> <!--<img src="../img/deco/map.png" alt="background" class="mil-footer-bg">-->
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

