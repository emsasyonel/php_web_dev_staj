<!DOCTYPE html>
<html lang="tr">
<?php	
$sayi=rand(10000,99999);
$data = $sayi;
$cipher = 'AES-128-ECB';
$Anah = 'aa.2FK8SD35t68s.hT8sG21DmNWhh5';
$AnahK= 'sd.Hfg52RHf69.XXXf5HLw337BD9HG';
$gs = openssl_encrypt($data, $cipher, $Anah);
$gsk = openssl_encrypt($data, $cipher, $AnahK);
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
    <!-- itsulu css -->
    <link rel="stylesheet" href="css/style.css">
	<script type="text/javascript" src="./js/jquery-1.8.3.min.js"></script>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7011171266230210"
     crossorigin="anonymous"></script>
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
    <title>3.NESIL YAZILIM ve BİLİŞİM</title>
</head>

<body>
    <!-- wrapper -->
    <div class="mil-wrapper">
        <!-- top bar -->
        <div class="mil-top-position mil-fixed">
            <div class="mil-top-panel mil-top-panel-transparent mil-animated">
                <!-- mil-top-panel-transparent -->
                <div class="container-fluid">
                    <a href="./" class="mil-logo" style="width: 300px"></a>
                    <div class="mil-navigation">
                        <p class="mil-light">İşletmelere Yönelik <span class="mil-accent">IT Çözümleri & Hizmetleri</span> Sunuyoruz</p></div>
                    <!-- mobile menu button -->
                    <div class="mil-menu-btn">
                        <span></span>
                    </div>
                    <!-- mobile menu button end -->
                </div>
            </div>
        </div>
        <!-- top bar end -->

        <!-- coming soon -->
        <div class="mil-dark-bg mil-add-page">
            <img src="img/photo/20.jpg" alt="background" class="mil-background-image">
            <div class="mil-overlay"></div>
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-xl-4">

                        <h1 class="mil-light mil-mb-15">Çok <span class="mil-accent">Yakında</span></h1>
                        <p class="mil-light-soft">Web Sitemiz Üzerinde Çalışıyoruz.</p>

                    </div>
                    <div class="col-xl-6">

                        <div class="row align-items-center">
                            <div class="col-lg-5">

                                <h4 class="mil-light mil-mb-30"><span class="mil-accent">3.NESİL </span>E-mail listesine<br> 
                                  Eklenin</h4>

                            </div>
                            <div class="col-lg-7">

                                <p class="mil-light-soft mil-mb-30">Sitemizde çalışmalar devam etmektedir. Bu çalışmalardan ve ileride yayınlanacak makalelerden haberdar olmak için mail listesine kayıt olun.</p>

                            </div>
                        </div>
                        <form class="mil-subscribe-form mil-mb-30" method="post">							
							<div>
                            <input type="email" name="useremail" placeholder="E-Mail Adresi" class="useremail">                            
							</div><div id="sonuc"></div>
							<img src="resim.php?r=<?php echo $gs;?>&y="/>
							<br><input type="text" name="gsK" placeholder="Güvenlik Kodu" class="input">
							<button type="submit" class="gonder mil-button mil-accent-bg">
                            <p>Ekle</p>
                            </button>
							<div class="mil-checbox-frame mil-mb-60">
                                <input class="mil-checkbox" id="checkbox-1" type="checkbox" name="onay" value="1" required>								
                                <label for="checkbox-1" class="mil-text-sm mil-light">Etkinlikleriniz ve hizmetleriniz hakkına haberdar olmak için mail listesine kayıt olmak istiyorum.<a href="#." class="mil-accent"></a></label>
                            </div>
                        </form>
                        
                        <a href="mailto:info@3nesil.com.tr" class="mil-link mil-light"><span>info@3nesil.com.tr</span><i class="fas fa-arrow-right"></i></a>
						 <br><a href="ucnesil.com.tr" class="mil-link mil-light"><span>Online  Servis</span><i class="fas fa-arrow-right"></i></a>

                    </div>
                </div>
            </div>
        </div>
        <!-- coming soon end -->

        <div class="mil-addition-bottom">
            <div class="container-fluid">
                <p class="mil-text-sm mil-light-soft">© 3.NESIL 2023</p>
                <p class="mil-text-sm mil-light-soft">Her hakkı saklıdır.</p>
            </div>
        </div>

    </div>
    <!-- wrapper end -->

    <!-- jQuery js -->
    <script src="js/plugins/jquery.min.js"></script>
    <!-- swiper js -->
    <script src="js/plugins/swiper.min.js"></script>
    <!-- itsulu js -->
    <script src="js/main.js"></script>

</body>

</html>
