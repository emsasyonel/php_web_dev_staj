<?php
include("baglanti_sql.php");

$sql1 = "SELECT COUNT(*) as toplam_satir, MAX(TARIH) as son_tarih FROM Cihaz_takip";
$result1 = $baglanti->query($sql1);
$toplam_cihaz = 0;
$son_tarih = "";

if ($result1->num_rows > 0) {
    if ($row1 = $result1->fetch_assoc()) {
        $toplam_cihaz = $row1["toplam_satir"];
        $son_tarih = $row1["son_tarih"];
    }
}

$cihaz1 = "";
$firma1 = "";
$yazilim = "";
$klavuz = "";
$sonuc_durum = 0; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sn = $baglanti->real_escape_string($_POST["SN"]);
    $t_no = $baglanti->real_escape_string($_POST["T_NO"]);

    $stmt = $baglanti->prepare("SELECT * FROM Cihaz_takip WHERE SN=? AND T_NO=?");
    $stmt->bind_param("ss", $sn, $t_no);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        if ($row = $result->fetch_assoc()) {
            $sonuc_durum = 1; 
            $cihaz1 = "<ul>
                        <li><p>Durum: " . htmlspecialchars($row["DURUM"]) . "</p></li>
                        <li><p>Marka: " . htmlspecialchars($row["MARKA"]) . "</p></li>
                        <li><p>Model: " . htmlspecialchars($row["MODEL"]) . "</p></li>
                        <li><p>Özellik: " . htmlspecialchars($row["OZELLIK"]) . "</p></li>
                       </ul>";

            $firma1 = "<ul>
                        <li><p>Firma İsmi: " . htmlspecialchars($row["firma_adi"]) . "</p></li>
                        <li><p>Telefon Numarası: " . htmlspecialchars($row["telefon"]) . "</p></li>
                        <li><p>Adres: " . htmlspecialchars($row["adress"]) . "</p></li>
                       </ul>";

            $yazilim = "<ul>
                         <li><p>Sürücü Linki: <a href='" . htmlspecialchars($row["link"]) . "' target='_blank'>Sürücü İndir</a></p></li>
                        </ul>";

            $klavuz = "<ul>
                        <li><p>Kullanım Kılavuzu: " . htmlspecialchars($row["dosya_adi"]) . "</p></li>
                        <li><p>Kılavuz Linki: <a href='" . htmlspecialchars($row["dosya_yolu"]) . "' target='_blank'>Kılavuzu İndir</a></p></li>
                       </ul>";
        }
    } else {
        $sonuc_durum = 0;
    }

    $stmt->close();
}

$baglanti->close();
?>

<div class="mil-banner-sm-3"> 
  <img src="img/photo/13.png" class="mil-background-image" style="object-position: center" data-swiper-parallax="-100" data-swiper-parallax-scale="1.1" alt="image">
  <div class="mil-overlay"></div>
  <div class="mil-banner-content">
    <div class="container mil-relative">
      <div class="row justify-content-between">
        <div class="col-xl-6"> 
          <span class="mil-suptitle mil-light mil-suptitle-2 mil-mb-30">Cihaz Kontrol</span>
          <h2 class="mil-light mil-mb-60">Teknik <span class="mil-accent">Takip</span> için kurulumunu yaptığımız cihazların takibini bu alandan yapabilirsiniz.</h2>
          <ul class="mil-simple-list mil-mb-50">
            <li><span class="mil-light">Kayıtlı Cihaz: <?php echo $toplam_cihaz; ?></span></li>
            <li><span class="mil-light">Son Kayıt Tarihi: <?php echo $son_tarih; ?></span></li>
          </ul>
          <p class="mil-light-soft mil-mb-120">Sizlere daha iyi hizmet verebilmek için kurulumunu yaptığımız tüm cihazlar kayıt altında.</p>
        </div>
        <div class="col-xl-5 mil-relative">
          <form method="post" action="" class="mil-event-form">
            <h4 class="mil-mb-60 mil-text-center">Cihaz Sorgulama</h4>
            <div class="mil-input-frame mil-dark-input mil-mb-30">
              <label class="mil-h6 mil-dark"><span>Takip</span><span class="mil-accent">Numarası</span></label>
              <input type="text" name="SN" required placeholder="">
            </div>
            <div class="mil-input-frame mil-dark-input mil-mb-30">
              <label class="mil-h6 mil-dark"><span>Güvenlik</span><span class="mil-accent">Kodu</span></label>
              <input type="text" name="T_NO" required placeholder="">
            </div>
            <input class="mil-checkbox" id="checkbox-1" type="checkbox" name="agree" value="1" required>
            <label for="checkbox-1" class="mil-text-sm mil-mb-30">Yukarıda bulunan bilgiler şahsıma veya şirketime aittir. Sorumluluğum altındadır.</label>
            <p class="mil-text-sm mil-mb-30">Cihaz bilgilerine ulaşarak garanti durumunu takip edebilirsiniz.</p>
            <button type="submit" class="mil-button mil-border mil-fw"><span>Sorgula</span></button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="mil-banner-panel">
  <div class="container">
    <div class="row">
      <div class="col-xl-6">
        <?php if ($sonuc_durum == 1) { ?>
          <h6><span class="mil-accent">Gelen</span> Sonuçlar</h6>
        <?php } else { ?>
          <h6><span class="mil-accent">Sonuç</span> Bulunamadı</h6>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<section class="mil-faqs mil-p-0-120">
  <div class="container">
    <div class="mil-tabs">
      <input type="radio" name="tabs" id="tab1" checked="checked">
      <label for="tab1">Cihaz Bilgileri</label>
      <div class="mil-tab">
        <div class="row justify-content-between">
          <div class="col-lg-7">
            <div class="mil-accordion">
              <h6>Cihaz Marka ve Model</h6>
            </div>
            <div class="mil-window">
              <p><?php echo $cihaz1; ?></p>
            </div>
          </div>
        </div>
      </div>

      <input type="radio" name="tabs" id="tab2">
      <label for="tab2">Firma Bilgileri</label>
      <div class="mil-tab">
        <div class="row justify-content-between">
          <div class="col-lg-7">
            <div class="mil-accordion">
              <h6>Firma Adı, Telefon ve Adresi</h6>
            </div>
            <div class="mil-window">
              <p><?php echo $firma1; ?></p>
            </div>
          </div>
        </div>
      </div>

      <input type="radio" name="tabs" id="tab3">
      <label for="tab3">Yazılım</label>
      <div class="mil-tab">
        <div class="row justify-content-between">
          <div class="col-lg-7">
            <div class="mil-accordion">
              <h6>Sürücü ve Programlar</h6>
            </div>
            <div class="mil-window">
              <p><?php echo $yazilim; ?></p>
            </div>
          </div>
        </div>
      </div>

      <input type="radio" name="tabs" id="tab4">
      <label for="tab4">Klavuz</label>
      <div class="mil-tab">
        <div class="row justify-content-between">
          <div class="col-lg-7">
            <div class="mil-accordion">
              <h6>Kullanım Kılavuzu</h6>
            </div>
            <div class="mil-window">
              <p><?php echo $klavuz; ?></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
