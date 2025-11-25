<?php include "../baglanti_sql.php" ?>
<?php
// Veritabanı bağlantısı


// Kampanya gönderme işlemi
if (isset($_POST['kampan'])) {
    $kambas = $_POST['kambas'];
    $kamac = $_POST['kamac'];
    $aktif = isset($_POST['chk']) ? 1 : 0;

    $kampanya_sorgu = "INSERT INTO kampanya (baslik, aciklama, aktif) VALUES ('$kambas', '$kamac', '$aktif')";
    mysqli_query($baglanti, $kampanya_sorgu);
}

// Durum güncelleme işlemi
if (isset($_POST['durum_guncelle'])) {
    $email = $_POST['email'];
    $durum = $_POST['durum'];

    $durum_sorgu = "UPDATE mail_list SET durum = '$durum' WHERE email = '$email'";
    mysqli_query($baglanti, $durum_sorgu);
}

?>
<style>
  .custom-width {
    width: 50%; /* Genişliği yarı yarıya düşürdük */
  }
</style>

<div class="content-body"> 
  <div class="container-fluid"> 
    <div class="row">
      
      <!-- Promosyon Kartı -->
      <div class="col-xl-4 col-lg-4">
        <div class="card">
          <div class="card-header border-0 pb-0">
            <h4 class="card-title">Promosyon</h4>
          </div>
          <div class="card-body p-0">
            <div id="DZ_W_Todo1" class="widget-media dz-scroll height400 my-4 px-4">
              <ul class="timeline">
                <!-- Promosyon Verileri -->
                <?php 
                $sorgu_promosyon = "SELECT * FROM promosyon";
                $select_promosyon = mysqli_query($baglanti, $sorgu_promosyon);

                while ($row = mysqli_fetch_assoc($select_promosyon)) {
                    $ip_adres = $row['IP'];
                    $kod = $row['KOD'];
                    $tarih = $row['TARIH'];
                    $isim = $row['promosyon'];

                    echo '<li>
                        <div class="timeline-panel">
                            <div class="media-body">
                                <h6 class="mb-1">'. $ip_adres .' / '. $kod .'</h6>
                                <small class="d-block">'. $tarih .' / '. $isim .'</small>
                            </div>
                        </div>
                    </li>';
                }
                ?>
                <!-- Döngü Bitiş -->
                <li>
                  <div class="timeline-panel">
                    <div class="media-body">
                      <h5 class="mb-1">Kayıt Adet : <?php echo mysqli_num_rows($select_promosyon); ?></h5>
                    </div>
                    <div class="dropdown">
                      <button type="button" class="btn btn-primary light sharp" data-bs-toggle="dropdown">
                        <svg width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
                          <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <circle fill="#000000" cx="5" cy="12" r="2"/>
                            <circle fill="#000000" cx="12" cy="12" r="2"/>
                            <circle fill="#000000" cx="19" cy="12" r="2"/>
                          </g>
                        </svg>
                      </button>
                      <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="?islem=promosyon&veri=tam">Tümünü Göster</a>
                      </div>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Kampanya Kartı -->
      <div class="col-xl-4 col-lg-4">
        <div class="card">
          <div class="card-header border-0 pb-0">
            <h4 class="card-title">Kampanya</h4>
          </div>
          <div class="card-body p-0">
            <div id="DZ_W_Todo2" class="widget-media dz-scroll height400 my-4 px-4">
              <ul class="timeline">
                <!-- Kampanya Formu -->
                <li>
                  <div class="timeline-panel">
                    <div class="media-body">
                      <form id="formkampanya" method="post">
                        <div class="mb-3">
                          <input type="text" class="form-control input-default" name="kambas" value="Reklam İndirimi" placeholder="Kampanya Başlığı">
                        </div>
                        <div class="mb-3">
                          <textarea class="form-txtarea form-control" rows="8" id="comment" name="kamac" placeholder="Kampanya detay">Tebrikler, kare kodu okutarak indirim hakkı kazandınız. Kayıt olun %10 indirim kazanın.</textarea>
                        </div>
                        <div class="form-check custom-checkbox mb-3">
                          <input type="checkbox" class="form-check-input" checked name="chk" value="1" id="customCheckBox4">
                          <label class="form-check-label" for="customCheckBox4">Aktif</label>
                        </div>
                        <button type="submit" name="kampan" value="1" class="btn btn-primary mb-2">Gönder</button>
                      </form>
                    </div>
                  </div>
                </li>
                <!-- Döngü Bitiş -->
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Mail Listesi Kartı -->
      <div class="col-xl-4 col-lg-4">
        <div class="card">
          <div class="card-header border-0 pb-0">
            <h4 class="card-title">Mail Listesi</h4>
          </div>
          <div class="card-body p-0">
            <div id="DZ_W_Todo3" class="widget-media dz-scroll height400 my-4 px-4">
              <ul class="timeline">
                <!-- Mail Listesi Verileri -->
                <?php
                $sorgu_mail = "SELECT * FROM mail_list";
                $select_mail = mysqli_query($baglanti, $sorgu_mail);

                while ($row = mysqli_fetch_assoc($select_mail)) {
                    $email = $row['mail'];
                    $ip_adres = $row['ip'];
                    $tarih = $row['kontrol'];

                    echo '<li>
                        <div class="timeline-panel">
                            <div class="media-body">
                                <h6 class="mb-1">'. $ip_adres .' - '. $tarih .'</h6>
                                <small class="d-block"><a href="mailto:'. $email .'">'. $email .'</a></small>
                            </div>
                        </div>
                    </li>';
                }
                ?>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Promosyon - Mail Listesi Tablosu -->
      <div class="col-xl-12">
        <div class="card">
          <div class="card-body p-0">
            <div class="table-responsive active-projects manage-client">
              <div class="tbl-caption">
                <h4 class="heading mb-0">Promosyon - Mail Listesi</h4>
              </div>
              <table id="reports-tbl" class="table">
                <thead>
                  <tr>
                    <th>Mail</th>
                    <th>Kod</th>
                    <th>IP Adresi</th>
                    <th>Tarih</th>
                    <th>Durum</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                                    $query = "SELECT * FROM promosyon";
                                    $select_query = mysqli_query($baglanti, $query);
                                    while($row = mysqli_fetch_assoc($select_query)){
                                      $kod = $row['KOD'];
                                      $tarih = $row['TARIH'];

                                    }
                  $sorgu_promosyon = "SELECT * FROM mail_list";
                  $select_promosyon = mysqli_query($baglanti, $sorgu_promosyon);

                  while ($row = mysqli_fetch_assoc($select_promosyon)) {
                      $isim = $row['mail'];
                      $mail = $row['mail'];
                      $ip_adres = $row['ip'];
                      $durum = $row['kontrol'];

                      echo '<tr>
                          <td><a href="mailto:'. $mail .'">'. $mail .'</a></td>
                          <td>'. $kod .'</td>
                          <td>'. $ip_adres .'</td>
                          <td>'. $tarih .'</td>
                          <td>
                              <form method="post">
                                  <input type="hidden" name="email" value="'. $mail .'">
                                  <select name="durum" class="form-control custom-width">
                                      <option value="1" '. ($durum == 1 ? 'selected' : '') .'>Aktif</option>
                                      <option value="0" '. ($durum == 0 ? 'selected' : '') .'>Pasif</option>
                                  </select>
                                  <button type="submit" name="durum_guncelle" class="btn btn-primary btn-sm">Güncelle</button>
                              </form>
                          </td>
                      </tr>';
                      
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
