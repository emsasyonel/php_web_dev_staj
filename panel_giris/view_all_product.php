<?php include "../baglanti_sql.php"; ?>
<?php
ob_start();
// session_start();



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
  
  body, html {
    overflow-x: hidden;
    margin: 0;
    padding: 0;
  }
  
  .mil-wrapper {
    padding: 0;
  }

  .container-fluid {
    max-width: 100vw; 
  }

  .row {
    margin-right: 0;
    margin-left: 0;
  }

  .col-lg-6 {
    max-width: 100%;
  }
  .table {
    table-layout: fixed; 
    word-wrap: break-word; 
}

.table td, .table th {
    white-space: normal; 
    overflow: hidden;
    text-overflow: ellipsis; 
}

.table-responsive {
    overflow-x: auto; 
}

.table {
    max-width: 100%; 
}



</style>
<title>3.NESİL ADMİN ÜRÜN GÖRÜNTÜLEME</title>
</head>
<body>
        <div class="container-fluid"> 
        <h2 style="color: white;" class="mil-light mil-mb-90">Tüm  <span class="mil-accent">Ürünler</span></h2>
        <div class="row"> 
          <div class="table-responsive">
	<table id="example" class="display table table-striped table-bordered" style="min-width: 845px">
		<thead>
			<tr>
				
				<th>Seri Numarası</th>
				<th>T_NO</th>
				<th>Durum</th>
				<th>Marka</th>
				<th>Model</th>
        <th>Özellik</th>
				<!-- <th>Tarih</th> -->
				<!-- <th>Genel Bilgi</th> -->
				<th>Firma Adı</th>
				<!-- <th>Adres</th>
				<th>Telefon</th>
				<th>Link</th>
				<th>Dosya Adı</th>
				<th>Dosya Yolu</th>
				<th>Detay</th> -->
				<th>Cins</th>
        <th>İncele</th>
                <th>Düzenle</th>
                <th>Sil</th>

			</tr>
		</thead>
		<tbody>
            <?php 
            
                $query = "SELECT * FROM cihaz_takip";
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


                    echo "<tr>";
                    
                    echo "<td>$seri_numarasi</td>";
                    echo "<td>$t_no</td>";
                    echo "<td>$durum</td>";
                    echo "<td>$marka</td>";
                    echo "<td>$model</td>";
                    // echo "<td>$ozellik</td>";
                    // echo "<td>$tarih</td>";
                    echo "<td>$genel_bilgi</td>";
                    echo "<td>$firma_adi</td>";
                    // echo "<td>$adres</td>";
                    // echo "<td>$telefon</td>";
                    // echo "<td>$link</td>";
                    // echo "<td>$dosya_adi</td>";
                    // echo "<td>$dosya_yolu</td>";
                    // echo "<td>$detay</td>";
                    echo "<td>$cins</td>";

                    echo "<td><a href='info.php?source=edit_user&edit_user=$id'><button type='button' class='btn btn-info'><i class='fa-solid fa-phone-volume me-2'></i>Info</button></a></td>";
                    echo "<td><a href='edit_product.php?source=edit_user&edit_user=$id'><button type='button' class='btn btn-success'><i class='fa-solid fa-gear me-2'></i>Düzenle</button></a></td>";
                    echo "<td><a href='view_all_product.php?delete1=$id'><button type='button' class='btn btn-danger'><i class='fa-solid fa-circle-exclamation me-2'></i>Sil</button></a></td>";
                    echo "</tr>";
                }    
            ?>
            <?php 
                if(isset($_GET['delete1'])){
                    $the_product_id = $_GET['delete1'];
                    $query = "DELETE FROM cihaz_takip WHERE id = {$the_product_id}";
                    $delete_query = mysqli_query($baglanti, $query);
                    header("Location: ../panel_giris/index.php");
                }
            ?>

		</tbody>
		<tfoot>
			<tr>
          <th>Seri Numarası</th>
          <th>T_NO</th>
          <th>Durum</th>
          <th>Marka</th>
          <th>Model</th>
          <!-- <th>Özellik</th>
          <th>Tarih</th> -->
          <th>Genel Bilgi</th>
          <th>Firma Adı</th>
          <!-- <th>Adres</th>
          <th>Telefon</th>
          <th>Link</th>
          <th>Dosya Adı</th>
          <th>Dosya Yolu</th>
          <th>Detay</th> -->
          <th>Cins</th>
          <th>İncele</th>
          <th>Düzenle</th>
          <th>Sil</th>
			</tr>
		</tfoot>
	</table>
</div>
</div>
</div>


  <!-- <footer class="mil-dark-bg"> <img src="../img/deco/map.png" alt="background" class="mil-footer-bg">
    <div class="mil-footer-bottom">
      <div class="container">
        <p class="mil-text-sm mil-light">© 3.NESİL 2023</p>
        <p class="mil-text-sm mil-light"></p>
        <p class="mil-text-sm mil-light">Tüm hakkı saklıdır</p>
      </div>
    </div>
  </footer> -->
  <!-- <div class="row align-items-center justify-content-between mil-mb-90">
    <div class="col-xl-6">
      <h2>3.NESİL<span class="mil-accent"> Cihaz Ekleme Paneli</span></h2>
    </div>
    <div class="col-xl-5">
      <p>Görünür web sitesi admin paneli giriş sayfası. Bu sayfadan sonra yapacağınız tüm değişikliler sitede yayınlanacaktır. Değişiklikleri yaptıktan ve kaydetmeden önce lütfen kontrol ediniz.</p>
    </div>
  </div> -->
</div>


</body>
</html>
