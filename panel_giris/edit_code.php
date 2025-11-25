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
<title>3.NESİL ADMİN KOD DÜZENLEME</title>
</head>
<body>
<div class="mil-wrapper">
  <section class="mil-contact mil-gradient-bg mil-p-120-0">
    <div class="mil-deco mil-deco-accent" style="top: 0; right: 10%;"></div>
    <div class="container">
      <h2 style="color: white;" class="mil-light mil-mb-90">Kodu  <span class="mil-accent">Düzenle</span> <a href="../panel_giris/index.php" class="btn btn-primary btn-icon-xxs"><i class="fa-solid fa-house-chimney"></i> Anasayfa</a></h2>
      <form method="post">
        <div class="row">
          <div class="col-lg-6">
        
<?php 

if(isset($_GET['edit_user'])){
  $the_code_id = $_GET['edit_user'];

  $query = "SELECT * FROM cihaz_ekle WHERE id = $the_code_id";
  $select_product = mysqli_query($baglanti, $query);
  while($row = mysqli_fetch_assoc($select_product)){
    $id = $row['id'];
    $sirket_ismi = $row['sirket_ismi'];
    $sirket_kod = $row['sirket_kod'];
    $cihaz_modeli = $row['cihaz_modeli'];
    $model_kod = $row['model_kod'];
    $cinsi = $row['cinsi'];
    $cins_kod = $row['cins_kod'];
  }
}
if(isset($_POST['kod_duzenle'])){
  $Sirket_ismi = mysqli_real_escape_string($baglanti, $_POST['sirket_ismi']);
  $Sirket_kod = mysqli_real_escape_string($baglanti, $_POST['sirket_kod']);
  $Cihaz_modeli = mysqli_real_escape_string($baglanti, $_POST['cihaz_modeli']);
  $Model_kod = mysqli_real_escape_string($baglanti, $_POST['model_kod']);
  $Cinsi = mysqli_real_escape_string($baglanti, $_POST['cins']);
  $Cins_kod = mysqli_real_escape_string($baglanti, $_POST['cins_kod']);

  $query = "UPDATE cihaz_ekle SET ";
  $query .= "sirket_ismi = '{$Sirket_ismi}', ";
  $query .= "sirket_kod = '{$Sirket_kod}', ";
  $query .= "cihaz_modeli = '{$Cihaz_modeli}', ";
  $query .= "model_kod = '{$Model_kod}', ";
  $query .= "cinsi = '{$Cinsi}', ";
  $query .= "cins_kod = '{$Cins_kod}' ";
  $query .= " WHERE id = $the_code_id";

  $edit_code_query = mysqli_query($baglanti, $query);

  header("Location: ../panel_giris/view_all_code.php");
}


?>
            
        

          <div class="mil-input-frame mil-mb-30">
            <form action="" method="post">
            <div class="mil-input-frame mil-mb-30">
            <form action="" method="post">

            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="seri_numarasi">Şirket İsmi</label>    
              <input type="text" class="form-control" value="<?php echo $sirket_ismi ?>" id="seri_numarasi" name="sirket_ismi" >
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="random_numara">Şirket Kod</label>    
              <input type="number" class="form-control" min="100" max="999" oninput="limitDigits(this)" value="<?php echo $sirket_kod; ?>" name="sirket_kod">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="random_numara">Cihaz Modeli</label>    
              <input type="text" class="form-control" value="<?php echo $cihaz_modeli ?>" name="cihaz_modeli">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Model Kod</label>    
              <input type="number" class="form-control" min="10" max="99" oninput="limitDigitss(this)" value="<?php echo $model_kod ?>" name="model_kod">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Cins</label>    
              <input type="text" class="form-control" value="<?php echo $cinsi; ?>" name="cins">
            </div>
            <div class="mil-input-frame mil-light-input mil-mb-30">
              <label style="color: white;" for="genel_bilgi">Cins Kod</label>    
              <input type="number" class="form-control" min="10" max="99" oninput="limitDigitss(this)" value="<?php echo $cins_kod; ?>" name="cins_kod">
            </div>

          </div>
          <br>
          <div class="col-12">
            <button name="kod_duzenle" type="submit" class="btn btn-primary"><span>Düzenle</span></button>
          </div>
        </div>
      </form>
    </div>
  </section>
  <footer class="mil-dark-bg"><img src="../img/deco/map.png" alt="background" class="mil-footer-bg">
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
function limitDigits(input) {
  if (input.value.length > 3) {
    input.value = input.value.slice(0, 3); 
  }
}
function limitDigitss(input) {
  if (input.value.length > 2) {
    input.value = input.value.slice(0, 2);  
  }
}

</script>

</body>
</html>

