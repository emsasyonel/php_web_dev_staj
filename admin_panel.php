<?php
ob_start();
session_start();

function str_rand( int $length = 64 ) { // 64 = 32
  $length = ( $length < 4 ) ? 4 : $length;
  return bin2hex( random_bytes( ( $length - ( $length % 2 ) ) / 2 ) );
}
$kod = str_rand();
$HATA = "";
$onay=0;
include( "baglanti_sql.php" );
if ( isset( $_POST[ "kadi" ] ) && isset( $_POST[ "sifre" ] ) ) {
  $post_kadi = $_POST[ "kadi" ];
  $post_sifre = $_POST[ "sifre" ];
  
  $sql = "SELECT * FROM kullanici where kuad='" . $post_kadi . "' and sifre='" . $post_sifre . "'";
  $sorgu = mysqli_query( $baglanti, $sql );
  if ( $sonuc = mysqli_fetch_assoc( $sorgu ) ) {
    $_SESSION[ "kullanici" ] = 1;
    $_SESSION[ "guv" ] = $kod;
    $_SESSION[ "ID" ] = $sonuc[ "id" ];
	$_GET[ "du" ] = 0;
	  $onay=1;
    header( "Location: ./panel_giris/?pg=0&kont=" . $kod );
  } else {
    $_GET[ "du" ] = 0;
    $HATA = "Kullanıcı bilgileri yanlış.";
  }
}

if ( isset( $_GET[ "du" ] ) ) {
  if ( $_GET[ "du" ] == 1 ) {
    $HATA = "Güvenlik";
  } elseif ( $_GET[ "du" ] == 2 ) {
    session_destroy();
    $HATA = "Panelden çıkış yaptınız.";
  }
  elseif ( $_GET[ "du" ] == 10 ) {
    session_destroy();
    $HATA = "Kullanıcı bilgileri ile giriş yapınız.";
  }
}
if($onay==1){
	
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
<title>3.NESİL ADMİN PANEL GİRİŞ</title>
</head>
<body>
<div class="mil-wrapper">
  <section class="mil-contact mil-gradient-bg mil-p-120-0">
    <div class="mil-deco mil-deco-accent" style="top: 0; right: 10%;"></div>
    <div class="container">
      <h2 class="mil-light mil-mb-90">Panel <span class="mil-accent">Giriş</span></h2>
      <form method="post">
        <div class="row">
          <div class="col-lg-6">
            <div class="mil-input-frame mil-mb-30">
              <label><span class="mil-light">Kullanıcı Adı</span><span class="mil-accent">Zorunlu alan</span></label>
              <input type="text" name="kadi" required placeholder="Kullanıcı Adı">
            </div>
            <div class="mil-input-frame mil-mb-30">
              <label><span class="mil-light">Şifre</span><span class="mil-accent">Zorunlu alan</span></label>
              <input type="password" name="sifre" required id="password" placeholder="Şifre">
            </div>
          </div>
          <div class="col-lg-6">
            <p class="mil-text-sm mil-light-soft mil-mb-15">Yayınlanan veriler için sorumluluk onayı.</p>
            <div class="mil-checbox-frame mil-mb-60">
              <input class="mil-checkbox" id="checkbox-1" type="checkbox" name="agree" value="1" required>
              <label for="checkbox-1" class="mil-text-sm mil-light">Admin panel içerisindeki yapacağım değişiklikler <a href="#." class="mil-accent">sorumluluğum altındadır.</a></label>
            </div>
          </div>
          <div class="col-12">
            <button type="submit" class="mil-button mil-accent-bg "><span>Giriş</span></button>
          </div>
        </div>
      </form>
    </div>
  </section>
  <footer class="mil-dark-bg"> <img src="img/deco/map.png" alt="background" class="mil-footer-bg">
    <div class="mil-footer-bottom">
      <div class="container">
        <p class="mil-text-sm mil-light">© 3.NESİL 2023</p>
        <p class="mil-text-sm mil-light"><?php echo $HATA; ?></p>
        <p class="mil-text-sm mil-light">Tüm hakkı saklıdır</p>
      </div>
    </div>
  </footer>
  <div class="row align-items-center justify-content-between mil-mb-90">
    <div class="col-xl-6">
      <h2>3.NESİL<span class="mil-accent"> Admin Panel</span></h2>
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
