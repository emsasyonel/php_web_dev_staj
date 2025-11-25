<?php include "../baglanti_sql.php"; ?>
<?php
ob_start();
session_start();

$sorgu = "SELECT IFNULL(MAX(sirket_kod), 99) as max_sirket_kod FROM cihaz_ekle";
$result_sirket = mysqli_query($baglanti, $sorgu);
$row_sirket = mysqli_fetch_array($result_sirket);
$sirket_kod = $row_sirket['max_sirket_kod'] + 1;

$sorgu2 = "SELECT IFNULL(MAX(model_kod), 9) as max_model_kod FROM cihaz_ekle";
$result_model = mysqli_query($baglanti, $sorgu2);
$row_model = mysqli_fetch_array($result_model);
$model_kod = $row_model['max_model_kod'] + 1;

$sorgu3 = "SELECT IFNULL(MAX(cins_kod), 9) as max_cins_kod FROM cihaz_ekle";
$result_cins = mysqli_query($baglanti, $sorgu3);
$row_cins = mysqli_fetch_array($result_cins);
$cins_kod = $row_cins['max_cins_kod'] + 1;

if(isset($_POST['kod_ekle'])){
    $sirket_ismi = mysqli_real_escape_string($baglanti, $_POST['sirket_ismi']);
    $cihaz_modeli = mysqli_real_escape_string($baglanti, $_POST['cihaz_modeli']);
    $cins = mysqli_real_escape_string($baglanti, $_POST['cinsi']);

    $query = "INSERT INTO cihaz_ekle(sirket_ismi, sirket_kod, cihaz_modeli, model_kod, cinsi, cins_kod) ";
    $query .= "VALUES('{$sirket_ismi}', '{$sirket_kod}', '{$cihaz_modeli}', '{$model_kod}', '{$cins}', '{$cins_kod}')";
    
    $result = mysqli_query($baglanti, $query);

    if(!$result){
        die("Sorgu başarısız oldu: " . mysqli_error($baglanti));
    } else {
        echo "Kodlar başarıyla eklendi!";
        
        header("Location: ../panel_giris/index.php");
    }
}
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
<title>3.NESİL ADMİN KOD EKLEME</title>
</head>
<body>
<div class="mil-wrapper">
  <section class="mil-contact mil-gradient-bg mil-p-120-0">
    <div class="mil-deco mil-deco-accent" style="top: 0; right: 10%;"></div>
    <div class="container">
      <h2 style="color: white;" class="mil-light mil-mb-90">Kod  <span class="mil-accent">Ekle</span> <a href="../panel_giris/index.php" class="btn btn-primary btn-icon-xxs"><i class="fa-solid fa-house-chimney"></i> Anasayfa</a></h2>
      <form method="post">
        <div class="row">
          <div class="col-lg-6">
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="sirket_ismi">Şirket İsmi</label>    
              <input type="text" class="form-control" id="sirket_ismi" name="sirket_ismi" >
            </div>
            
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="cihaz_modeli">Cihaz Modeli</label>    
              <input type="text" class="form-control" name="cihaz_modeli">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="cinsi">Cihaz Cinsi</label>    
              <input type="text" class="form-control" name="cinsi">
            </div>
          <br>
          <div class="col-12">
            <button name="kod_ekle" type="submit" class="btn btn-primary"><span>Ekle</span></button>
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

</body>
</html>
