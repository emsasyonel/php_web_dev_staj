        <div class="mil-banner-sm mil-deep-bg">
            <img src="img/deco/map.png" alt="background" class="mil-background-image">
            <div class="mil-deco mil-deco-accent" style="top: 47%; right: 10%; transform: rotate(90deg)"></div>
            <div class="mil-banner-content">
                <div class="container mil-relative">
                    <ul class="mil-breadcrumbs mil-mb-30">
                        <li><a href="./">Ana Sayfa</a></li>
                        <li><a href="?p=dnPqoxX2q9dWkXA25f9Gou3WO14yFpt4gp143SY7/YZNlc1jOUwoKvNvpMk+43ly">Tecrübe</a></li>
                    </ul>
					<h2 class="mil-uppercase">20+ <span class="mil-accent">YILLIk</span> TECRÜBE</h2>
                </div>
            </div>
        </div>
        <!-- banner end -->

        <!-- faq -->
        <section class="mil-faqs mil-p-0-120">
            <div class="mil-deco" style="bottom: 0; left: 10%; transform: rotate(180deg)"></div>
            <div class="container">

                <div class="mil-tabs">
					<?php 
$sql="SELECT * FROM tecrube_baslik";
$sorgu=mysqli_query($baglanti,$sql);
while ($sonuc=mysqli_fetch_assoc($sorgu)){
?>
                    <input type="radio" name="tabs" id="<?php echo $sonuc["id_tab"]; ?>" checked="checked">
                    <label for="<?php echo $sonuc["id_tab"]; ?>"><?php echo $sonuc["baslik"]; ?></label>
                    <div class="mil-tab">

                        <div class="row justify-content-between">
                            <div class="col-lg-4">
                                <h3 class="mil-up-font mil-mb-30"><span class="mil-accent"><?php echo $sonuc["slogan"]; ?>
									<p class="mil-mb-60"><?php echo $sonuc["aciklama"]; ?></p>
                            </div>
                            <div class="col-lg-7">

<?php 
										   $ic_sql = "SELECT * FROM tecrube where baslik=".$sonuc["id"];
										   $ic_sorgu=mysqli_query($baglanti,$ic_sql);
										   while( $ic_sonuc=mysqli_fetch_assoc($ic_sorgu)){
											   
?>
                                <div class="mil-accordion">
                                    <h6><?php echo $ic_sonuc["alt_baslik"]; ?></h6>
                                </div>
                                <div class="mil-panel">
                                    <div class="mil-window">
                                        <p><?php echo $ic_sonuc["aciklama"]; ?></p>
                                    </div>
                                </div>
<?php 
										   }
								?>
                               


                            </div>
                        </div>

                    </div>
<?php
}
?>

                </div>

            </div>
        </section>