<!-- banner -->
<div class="mil-banner-sm mil-deep-bg"> <img src="img/deco/map.png" alt="background" class="mil-background-image">
  <div class="mil-deco mil-deco-accent" style="top: 47%; right: 10%; transform: rotate(90deg)"></div>
  <div class="mil-banner-content">
    <div class="container mil-relative">
      <?php
      $sayi = 0;
      $sql = "SELECT COUNT('a') FROM projeler ";
      $sorgu = mysqli_query( $baglanti, $sql );
      if ( $sonuc = mysqli_fetch_assoc( $sorgu ) ) {
        $sayi = $sonuc[ 0 ];
      }


      $dongu = array( 0, 4 );
      $geri = 0;
      $ileri = 0;
      $ilk = $dongu[ 0 ];
      $son = $dongu[ 1 ];

      if ( isset( $_GET[ "ilk" ] ) && isset( $_GET[ "son" ] ) ) {
        $ilk = $_GET[ "ilk" ];
        $son = $_GET[ "son" ];
      }


      $page_de = "";
      $id = "";
      if ( isset( $_GET[ "s" ] ) ) {
        $page_de = $_GET[ "s" ];
        $id = $_GET[ "id" ];
        $id = str_replace( "?", "0", $id );
        $id = str_replace( "*", "0", $id );
        $id = str_replace( "/", "0", $id );
        $id = str_replace( ";", "0", $id );
        $id = str_replace( "S", "0", $id );
        $id = str_replace( "s", "0", $id );
        $id = str_replace( "a", "0", $id );
        $id = str_replace( "A", "0", $id );
        $id = str_replace( "e", "0", $id );
        $id = str_replace( "A", "0", $id );
      }
      $liste = "";
      $slogan = "";
      $page_de_bas = "";
      $liste = "Tüm Projeler";
      if ( $page_de == "pro" ) {
        $slogan = "Yaptığımız projeler hakkında detaylar";
        $sql = "SELECT * FROM projeler where id='" . $id . "'";
        $sorgu = mysqli_query( $baglanti, $sql );
        if ( $sonuc = mysqli_fetch_assoc( $sorgu ) ) {}
      }


      ?>
      <a href = "?p=DL7S4jl268kGOz95bMgGJs0Lcwvh5+jnszIiQNr8Ue36t2xFVc8Vdcc82t6duIsp" class = "mil-link link-left mil-mb-30"> <i class = "fas fa-arrow-left" > </i><span><?php echo $liste; ?></span> </a>
      <h2 class="mil-uppercase"><?php echo $slogan; ?></h2>
    </div>
  </div>
</div>
<!-- banner end -->
<?php
if ( $page_de == "pro" ) {
  ?>
<!-- project -->
<section class="mil-p-120-90">
  <div class="container">
    <div class="row flex-sm-row-reverse justify-content-between">
      <div class="col-lg-4 col-xl-3">
        <div class="mil-project-info mil-mb-60">
          <h5 class="mil-list-title mil-mb-30">Proje ön bilgi</h5>
          <p class="mil-mb-10">Proje Adı</p>
          <h6 class="mil-mb-15"><?php echo $sonuc["baslik"]; ?></h6>
          <div class="mil-divider mil-divider-left mil-mb-30"></div>
          <p class="mil-mb-10">Başlangıç Tarihi</p>
          <h6 class="mil-mb-15"><?php echo $sonuc["baslangictarihi"]; ?></h6>
          <div class="mil-divider mil-divider-left mil-mb-30"></div>
          <p class="mil-mb-10">Bitiş Tarihi</p>
          <h6 class="mil-mb-15"><?php echo $sonuc["bitistarihi"]; ?></h6>
          <div class="mil-divider mil-divider-left mil-mb-30"></div>
          <p class="mil-mb-10">Personel</p>
          <h6><?php echo $sonuc["personel"]; ?></h6>
        </div>
      </div>
      <div class="col-lg-7 col-xl-8"> <span class="mil-suptitle mil-suptitle-2 mil-mb-30"><?php echo $sonuc["baslik"]; ?></span>
        <h3 class="mil-mb-30">Detaylar</h3>
        <p class="mil-mb-60"><?php echo $sonuc["aciklama"]; ?></p>
        <h3 class="mil-mb-30">Our Solution</h3>
        <p class="mil-mb-60">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
        <div class="row">
          <div class="col-xl-6">
            <ul class="mil-check-icon-list mil-mb-15">
              <li> <img src="img/icons/sm/12.svg" alt="icon"> <span class="mil-dark">Quis suspendisse ultrices gravida.</span> </li>
              <li> <img src="img/icons/sm/12.svg" alt="icon"> <span class="mil-dark">Consectetur adipiscing elit.</span> </li>
              <li> <img src="img/icons/sm/12.svg" alt="icon"> <span class="mil-dark">Quis suspendisse ultrices gravida.</span> </li>
              <li> <img src="img/icons/sm/12.svg" alt="icon"> <span class="mil-dark">Consectetur adipiscing elit.</span> </li>
            </ul>
          </div>
          <div class="col-xl-6 mil-mb-30">
            <ul class="mil-check-icon-list">
              <li> <img src="img/icons/sm/12.svg" alt="icon"> <span class="mil-dark">Quis suspendisse ultrices gravida.</span> </li>
              <li> <img src="img/icons/sm/12.svg" alt="icon"> <span class="mil-dark">Consectetur adipiscing elit.</span> </li>
              <li> <img src="img/icons/sm/12.svg" alt="icon"> <span class="mil-dark">Quis suspendisse ultrices gravida.</span> </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php } ?>
<!-- project end -->

<div class="container">
  <div class="mil-divider"></div>
</div>

<!-- project -->
<section class="mil-p-120-60">
  <div class="container">
    <?php
    if ( $page_de == "pro" ) {
      ?>
    <div class="row flex-sm-row-reverse justify-content-between align-items-center">
      <div class="col-xl-5 mil-mb-60">
        <h3 class="mil-mb-30">The Impact</h3>
        <p class="mil-mb-30">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
        <div class="mil-icon-box-head mil-long mil-mb-15">
          <div class="mil-icon-frame mil-icon-frame-sm"> <img src="img/icons/sm/7.svg" alt="icon"> </div>
          <p class="mil-dark">It is a long established fact that a reader will be</p>
        </div>
        <div class="mil-icon-box-head mil-long mil-mb-15">
          <div class="mil-icon-frame mil-icon-frame-sm"> <img src="img/icons/sm/4.svg" alt="icon"> </div>
          <p class="mil-dark">There are many variations of passages</p>
        </div>
        <div class="mil-icon-box-head mil-long mil-mb-15">
          <div class="mil-icon-frame mil-icon-frame-sm"> <img src="img/icons/sm/8.svg" alt="icon"> </div>
          <p class="mil-dark">All the Lorem Ipsum generators</p>
        </div>
        <div class="mil-icon-box-head mil-long mil-mb-15">
          <div class="mil-icon-frame mil-icon-frame-sm"> <img src="img/icons/sm/9.svg" alt="icon"> </div>
          <p class="mil-dark">Asearch for 'lorem ipsum' will uncover many</p>
        </div>
      </div>
      <div class="col-xl-6 mil-mb-60">
        <div class="mil-project-cover"> <img src="img/projects/2.jpg" alt="Project"> </div>
      </div>
    </div>
    <?php
    }
    if ( !$page_de == "pro" ) {
      $resyon = 0;
      $sayfano = 0;
      $yon = "flex-sm-row-reverse";
      $slogan = "Yaptığımız projeler";
      $sql = "SELECT * FROM projeler ORDER BY ID DESC limit " . $ilk . ", " . $son . " ";
      $sorgu = mysqli_query( $baglanti, $sql );
      while ( $sonuc = mysqli_fetch_assoc( $sorgu ) ) {
        $sayfano += 1;
        ?>
    <div class="row <?php if($resyon == 0){ echo $yon; } ?> justify-content-between align-items-center">
      <div class="col-xl-5 mil-mb-60">
        <h3 class="mil-mb-30">The Impact</h3>
        <p class="mil-mb-30">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
        <div class="mil-icon-box-head mil-long mil-mb-15">
          <div class="mil-icon-frame mil-icon-frame-sm"> <img src="img/icons/sm/7.svg" alt="icon"> </div>
          <p class="mil-dark">It is a long established fact that a reader will be</p>
        </div>
        <div class="mil-icon-box-head mil-long mil-mb-15">
          <div class="mil-icon-frame mil-icon-frame-sm"> <img src="img/icons/sm/4.svg" alt="icon"> </div>
          <p class="mil-dark">There are many variations of passages</p>
        </div>
        <div class="mil-icon-box-head mil-long mil-mb-15">
          <div class="mil-icon-frame mil-icon-frame-sm"> <img src="img/icons/sm/8.svg" alt="icon"> </div>
          <p class="mil-dark">All the Lorem Ipsum generators</p>
        </div>
        <div class="mil-icon-box-head mil-long mil-mb-15">
          <div class="mil-icon-frame mil-icon-frame-sm"> <img src="img/icons/sm/9.svg" alt="icon"> </div>
          <p class="mil-dark">Asearch for 'lorem ipsum' will uncover many</p>
        </div>
      </div>
      <div class="col-xl-6 mil-mb-60">
        <div class="mil-project-cover"> <img src="img/projects/2.jpg" alt="Project"> </div>
      </div>
    </div>
    <?php
    if ( $resyon == 1 ) {
      $resyon = 0;
    } else {
      $resyon += 1;
    }

    }
    }
    ?>
  </div>
</section>
<!-- project end -->

<div class="container">
  <div class="mil-divider"></div>
</div>

<!-- conclusion -->
<section class="mil-p-120-60">
  <div class="mil-deco" style="top: 0; left: 30%;"></div>
  <div class="container">
    <div class="row align-items-end mil-mb-90">
      <div class="col-xl-6">
        <h2 class="mil-mb-30">Conclusion</h2>
        <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has.</p>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6 col-xl-4">
        <div class="mil-icon-box-2 mil-mb-60">
          <div class="mil-icon-frame mil-icon-frame-md mil-icon-bg mil-mb-30"> <img src="img/icons/md/1.svg" alt="icon"> </div>
          <div class="mil-box-text">
            <h4 class="mil-mb-30">Data Engineering</h4>
            <p class="mil-box-text mil-mb-30">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-xl-4">
        <div class="mil-icon-box-2 mil-mb-60">
          <div class="mil-icon-frame mil-icon-frame-md mil-icon-bg mil-mb-30"> <img src="img/icons/md/2.svg" alt="icon"> </div>
          <div class="mil-box-text">
            <h4 class="mil-mb-30">Channel Platforms</h4>
            <p class="mil-box-text mil-mb-30">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-xl-4">
        <div class="mil-icon-box-2 mil-mb-60">
          <div class="mil-icon-frame mil-icon-frame-md mil-icon-bg mil-mb-30"> <img src="img/icons/md/3.svg" alt="icon"> </div>
          <div class="mil-box-text">
            <h4 class="mil-mb-30">Dewelopment</h4>
            <p class="mil-box-text mil-mb-30">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- conclusion end -->

<div class="container">
  <div class="mil-divider mil-mb-60"></div>
</div>
<?php

if ( $page_de == "pro" ) {
  if ( $sonuc[ "id" ] >= 2 ) {
    $geri = $sonuc[ "id" ] - 1;
    $ileri = $sonuc[ "id" ] + 1;
  } elseif ( $sonuc[ "id" ] == 1 ) {
    $geri = $sonuc[ "id" ];
    $ileri = $sonuc[ "id" ] + 1;
  }

  ?>
<!-- pagination -->
<div class="container mil-mb-120">
  <div class="mil-pagination mil-hidden-button"> <a href="?p=DL7S4jl268kGOz95bMgGJs0Lcwvh5+jnszIiQNr8Ue36t2xFVc8Vdcc82t6duIsp&id=<?php echo $geri; ?>&s=pro&y=0F48GT4DUI56V6H9" class="mil-slider-nav">
    <div class="mil-slider-btn-prev mil-button-sm mil-blog-prev"><i class="fas fa-arrow-left"></i><span class="mil-h6">Geri</span></div>
    </a> <a href="?p=DL7S4jl268kGOz95bMgGJs0Lcwvh5+jnszIiQNr8Ue36t2xFVc8Vdcc82t6duIsp" class="mil-button-all"><span><i class="fas fa-list"></i></span></a>
    <div class="mil-slider-nav"> <a href="?p=DL7S4jl268kGOz95bMgGJs0Lcwvh5+jnszIiQNr8Ue36t2xFVc8Vdcc82t6duIsp&id=<?php echo $ileri; ?>&s=pro&y=0F48GT4DUI56V6H9" class="mil-slider-btn-next mil-blog-next"><span class="mil-h6">İleri</span><i class="fas fa-arrow-right"></i></a> </div>
  </div>
</div>
<?php
} else {


  ?>
<div class="container mil-mb-120">
  <div class="mil-pagination mil-hidden-button"> <a href="?p=DL7S4jl268kGOz95bMgGJs0Lcwvh5+jnszIiQNr8Ue36t2xFVc8Vdcc82t6duIsp&ilk=<?php 
if($ilk == 0 && $son == $dongu[1]){
    $ilk = 0;
    $son = $dongu[1];
    echo $ilk;
}else{
        echo $ilk - $dongu[1]; 
}     
      ?>&son=<?php
    if($ilk == 0 && $son == $dongu[1]){
    $ilk = 0;
    $son = $dongu[1];
        echo $son;
}else{
    echo $son - $dongu[1]; 
    }
      ?>" class="mil-slider-nav">
    <div class="mil-slider-btn-prev mil-button-sm mil-blog-prev"><i class="fas fa-arrow-left"></i><span class="mil-h6">Geri</span></div>
    </a> <a href="?p=DL7S4jl268kGOz95bMgGJs0Lcwvh5+jnszIiQNr8Ue36t2xFVc8Vdcc82t6duIsp" class="mil-button-all"><span><i class="fas fa-list"></i></span></a>
    <div class="mil-slider-nav" > <a href="?p=DL7S4jl268kGOz95bMgGJs0Lcwvh5+jnszIiQNr8Ue36t2xFVc8Vdcc82t6duIsp&ilk=<?php echo $ilk + $dongu[1]; ?>&son=<?php echo $son  + $dongu[1]; ?>" class="mil-slider-btn-next mil-blog-next" ><span class="mil-h6" >İleri</span><i class="fas fa-arrow-right"></i></a> </div>
  </div>
</div>
<?php
}
?>
<!-- pagination end --> 
