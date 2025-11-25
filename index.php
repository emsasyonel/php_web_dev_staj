<?php
ob_start();
session_start();

function GetIP_G() {
  if ( getenv( "HTTP_CLIENT_IP" ) ) {
    $ip = getenv( "HTTP_CLIENT_IP" );
  } elseif ( getenv( "HTTP_X_FORWARDED_FOR" ) ) {
    $ip = getenv( "HTTP_X_FORWARDED_FOR" );
    if ( strstr( $ip, ',' ) ) {
      $tmp = explode( ',', $ip );
      $ip = trim( $tmp[ 0 ] );
    }
  } else {
    $ip = getenv( "REMOTE_ADDR" );
  }
  return $ip;
}
$hata_mesaj="";
if(isset($_POST["yenile"])){
	$_SESSION[ "say" ] = 0;
}

$t_no;
$g_no;
$ip_no;
if ( isset( $_POST[ "t_no" ] ) && isset( $_POST[ "g_no" ] ) ) {
	$t_no=$_POST["t_no"];
	$g_no=$_POST["g_no"];
	$ip_no=GetIP_G();
	$t_no=str_replace(" ","0",$t_no);
	$t_no=str_replace("e","0",$t_no);
	$t_no=str_replace("E","0",$t_no);
	$t_no=str_replace("a","0",$t_no);
	$t_no=str_replace("A","0",$t_no);
	$t_no=str_replace("*","0",$t_no);
	$t_no=str_replace(";","0",$t_no);
	$t_no=str_replace("%","0",$t_no);
	$t_no=str_replace("\\","0",$t_no);
	$t_no=str_replace("/","0",$t_no);
	$t_no=str_replace("(","0",$t_no);
	$t_no=str_replace(")","0",$t_no);
	$t_no=str_replace("?","0",$t_no);
	$g_no=str_replace(" ","0",$g_no);
	$g_no=str_replace(";","0",$g_no);
	$g_no=str_replace("*","0",$g_no);
	$g_no=str_replace("?","0",$g_no);
	$g_no=str_replace("/","0",$g_no);
	$g_no=str_replace("\\","0",$g_no);
	$g_no=str_replace("%","0",$g_no);
	$g_no=str_replace("(","0",$g_no);
	$g_no=str_replace(")","0",$g_no);
  if ( isset( $_SESSION[ "IP" ] ) ) {
    if ( GetIP_G() == $_SESSION[ "IP" ] ) {
      $sorgu_say = $_SESSION[ "say" ];
      if ( $sorgu_say <= 2 ) {
        $sorgu_say++;
        $_SESSION[ "say" ] = $sorgu_say;
      } else {
        $hata_mesaj = "Çoksayıda yanlış sorgu yaptınız.<button type='submit' name='yenile' class='mil-button mil-border'><span>sıfırla ve sorgula</span></button>";
      }
    }
  } else {
    $_SESSION[ "say" ] = 0;
    $_SESSION[ "IP" ] = GetIP_G();
  }
}
?>
<!DOCTYPE html>
<html lang="tr">
<?php
include( "baglanti_sql.php" );
$sayi = rand( 10000, 99999 );
$data = $sayi;
$cipher = 'AES-128-ECB';
$Anah = 'aa.2FK8SD35t68s.hT8sG21DmNWhh5';
$AnahK = 'sd.Hfg52RHf69.XXXf5HLw337BD9HG';
$gs = openssl_encrypt( $data, $cipher, $Anah );
$gsk = openssl_encrypt( $data, $cipher, $AnahK );
?>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<!-- bootstrap grid css -->
<link rel="stylesheet" href="css/plugins/bootstrap-grid.css">
<!-- font awesome css -->
<link rel="stylesheet" href="css/plugins/font-awesome.min.css">
<!-- swiper css -->
<link rel="stylesheet" href="css/plugins/swiper.min.css">
<script type="text/javascript" src="./js/jquery-1.8.3.min.js"></script> 
<!-- itsulu css -->
<link rel="stylesheet" href="css/style.css">
<link rel="icon" href="img/logo/logo-dark_0.png" type="image/x-icon">
<title>3.NESİL YAZILI ve BİLİŞİM</title>
<script type="text/javascript">

		$(function(){		        
		$("#sonuc").hide();
		
		$(".gonder").click(function(){
				
			var value = $(".input").val();
			var mail = $(".useremail").val();
			var deger = "gsk="+value+"&useremail="+mail;
			if(!value || !mail){		
				alert("Boş Alan Bıraktın");
			}else{
				
				$.ajax({
				    type: "POST",
					url: "resim.php?y=<?php echo $gs; ?>&r=",
					data: deger,
					success: function(x){
						$("#sonuc").fadeIn(200).addClass("sonuc").html("");
						$("#sonuc").html(x);
					}
				});
				
			}
		
		});		
			
	});
	</script>
</head>
<?php
$page = "";

function sifre( $say, $key ) {
  for ( $i = 1; $i <= $say; $i++ ) {

    $data = $key;
    $cipher = 'AES-128-ECB';
    $Anah = 'aa.2FK8SD35t68s.hT8sG21DmNWhh5';
    $key = openssl_decrypt( $data, $cipher, $Anah );

  }
  return ( $key );
}
if ( isset( $_GET[ "p" ] ) ) {
  $page = $_GET[ "p" ];
  $page = str_replace( " ", "+", $page );
  $pages = sifre( 3, $page );
  $class = "mil-top-panel";
} else {
  $pages = "ansa";
  $class = "mil-top-panel mil-top-panel-transparent mil-animated";
}
?>
<body>

<!-- wrapper -->
<div class="mil-wrapper"> 
  
  <!-- top bar -->
  <div class="mil-top-position mil-fixed">
    <div class="<?php echo $class;?>"> 
      <!-- mil-top-panel-transparent -->
      <div class="container"> <a href="./" class="mil-logo" style="width: 140px"></a>
        <div class="mil-navigation">
          <nav>
            <ul>
              <li> <a href="./">Ana Sayfa</a> </li>
              <li class="mil-has-children"><a href="#">Kurumsal</a>
                <ul>
                  <li><a href="?p=bX1RES/yywHmi79CLK7JTCWnSm85IULFHIwSBdRlyeCtG530JbHuuAGhUJ3WWQt9">Hakkımızda</a></li>
                  <li><a href="?p=bX1RES/yywHmi79CLK7JTCWnSm85IULFHIwSBdRlyeCtG530JbHuuAGhUJ3WWQt9#mivi">Misyon</a></li>
                  <li><a href="?p=bX1RES/yywHmi79CLK7JTCWnSm85IULFHIwSBdRlyeCtG530JbHuuAGhUJ3WWQt9#mivi">Vizyon</a></li>
                  <li><a href="#">Tecrübe</a></li>
                  <li><a href="#">Çalışanlarımız</a></li>
                  <li><a href="?p=bX1RES/yywHmi79CLK7JTCWnSm85IULFHIwSBdRlyeCtG530JbHuuAGhUJ3WWQt9#biz">Hizmetlerimiz</a></li>
                  <li><a href="#">AR-GE</a></li>
                </ul>
              </li>
              <li class="mil-has-children"> <a href="#">Servisler</a>
                <ul>
                  <li><a href="https://ucnesil.com.tr">Online Servis</a></li>
                  <li><a href="?p=ZOBjgNQdvejb4Ji2iFWskyCB/9QK5ZV35jRI0SCOlcgTNe0zkIvpeoA+WZ58BPwv">Cihaz Sorgulama</a></li>                 
                </ul>
              </li>
              <li> <a href="#">Makaleler</a>
              </li>
              <li><a href="#">Blog</a></li>
              <li><a href="?p=Thd7c8cqfTJrBhVQgScnWLdeZBB9AddTAFuFlqXMahqZXYiPfqaAUi8S1LWg3hZ4">İletişim</a></li>              
            </ul>
            <div class="mil-search-icon">
              <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M20.5848 19.7029C20.3908 19.8999 20.1358 19.997 19.8808 19.997C19.6268 19.997 19.3718 19.8999 19.1778 19.7029L15.5118 16.2199C13.9778 17.2549 12.3798 17.997 9.92584 17.997C4.98484 17.997 0.964844 13.959 0.964844 8.99695C0.964844 4.34995 4.98484 0.199951 9.92584 0.199951C14.8668 0.199951 18.8858 4.34995 18.8858 8.99695C18.8858 11.118 18.1468 13.68 16.9188 14.608L20.5848 18.29C20.9738 18.681 20.9738 19.3129 20.5848 19.7029ZM9.92584 1.99695C6.82984 1.99695 2.95684 5.13695 2.95684 8.99695C2.95684 12.857 6.82984 15.998 9.92584 15.998C11.8398 15.998 13.5758 15.217 14.8368 13.957C14.8408 13.952 14.8418 13.945 14.8468 13.941C14.8518 13.936 14.8578 13.935 14.8628 13.93C16.1168 12.663 16.8948 10.92 16.8948 8.99695C16.8948 5.13695 13.7678 1.99695 9.92584 1.99695Z" />
              </svg>
            </div>
          </nav>
        </div>
        <!-- mobile menu button -->
        <div class="mil-menu-btn"> <span></span> </div>
        <!-- mobile menu button end --> 
      </div>
    </div>
  </div>
  
  <!-- top bar end -->
  <?php

  if ( ( include $pages . '.php' ) == TRUE ) {

  } else {
    include( "404.html" );
  }
  ?>
  <!-- footer -->
  <footer class="mil-dark-bg"> <img src="img/deco/map.png" alt="background" class="mil-footer-bg">
    <div class="container">
      <div class="mil-footer-content mil-p-120-90">
        <div class="row justify-content-between align-items-center">
          <div class="col-xl-4 mil-mb-30"> <img src="img/logo/logo-light.png" alt="" class="mil-logo mil-mb-30" style="width: 140px">
            <p class="mil-light-soft mil-mb-30">3.NESİL Yazılım ve Bilişim olarak müşterilerimize zamanında ve tam servis ilkesi ile çalışmaktayız.</p>
            
            <!-- <a href="#." class="mil-app-btn mil-mb-5">
                                <i class="fab fa-google-play"></i>
                                <div class="mil-app-text">
                                    <span class="mil-accent mil-text-sm">Available on the</span>
                                    <div class="mil-h6">Google Play</div>
                                </div>
                            </a>

                            <a href="#." class="mil-app-btn">
                                <i class="fab fa-apple"></i>
                                <div class="mil-app-text">
                                    <span class="mil-accent mil-text-sm">Download on the</span>
                                    <div class="mil-h6">App Store</div>
                                </div>
                            </a>--> 
            
          </div>
          <div class="col-xl-7 mil-mt-60-adapt">
            <div class="row">
              <div class="col-lg-7 mil-mb-30">
                <h3 class="mil-light mil-mb-30"><span class="mil-accent">3.NESİL </span>E-mail listesine<br>
                  Eklenin</h3>
                <p class="mil-light-soft">Gelişmelerden ve makalelerden haberdar olmak için mail listesine kayıt olun..</p>
              </div>
              <div class="col-lg-5 mil-mb-30">
                <form action="?p=<?php echo $page; ?>">
                  <input class="useremail mil-rounded-input mil-text-center mil-mb-1" type="text"  name="useremail" placeholder="Mail Adresi" >
                  <img src="resim.php?r=<?php echo $gs; ?>&y=" alt="Customer" width="70" height="50" />
                  <input class="mil-rounded-input mil-text-center mil-mb-5 input" type="text" name="gsK" placeholder="Güvenlik Kodu">
                  <button type="submit" class="gonder mil-button mil-accent-bg mil-fw"><span>GÖNDER</span></button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="mil-divider mil-light"></div>
      <div class="mil-footer-links">
        <ul class="mil-social mil-light">
          <li class="mil-adapt-links"><a href="#.">Facebook</a><a href="#.">FB</a></li>
          <li class="mil-adapt-links"><a href="#.">Instagram</a><a href="#.">IG</a></li>
          <li class="mil-adapt-links"><a href="#.">LinkedIn</a><a href="#.">IN</a></li>
          <li class="mil-adapt-links"><a href="#.">Twitter</a><a href="#.">TW</a></li>
          <li class="mil-adapt-links"><a href="#.">YouTube</a><a href="#.">YT</a></li>
        </ul>
        <ul class="mil-additional-links mil-light">
          <li><a href="#.">Şartlar & koşullar</a></li>
          <li><a href="#.">Gizlilik Politikası</a></li>
          <li><a href="#.">Site Haritası</a></li>
        </ul>
      </div>
    </div>
    <div class="mil-footer-bottom">
      <div class="container">
        <p class="mil-text-sm mil-light">© 3.NESİL <?php echo date('Y'); ?></p>
        <p class="mil-text-sm mil-light">Tüm Hakkı Saklıdır</p>
      </div>
    </div>
  </footer>
  <!-- footer end --> 
  
</div>
<!-- wrapper end --> 

<!-- jQuery js --> 
<script src="js/plugins/jquery.min.js"></script> 
<!-- swiper js --> 
<script src="js/plugins/swiper.min.js"></script> 
<!-- itsulu js --> 
<script src="js/main.js"></script> 
<script src="js/forms.js"></script>
</body>
</html>
