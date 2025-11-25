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


</style>
<title>3.NESİL ADMİN KOD GÖRÜNTÜLEME</title>
</head>
<body>

        <div class="container-fluid"> 
        <h2 style="color: white;" class="mil-light mil-mb-90">Tüm  <span class="mil-accent">Kodlar</span></h2>
        <div class="row"> 

          <div class="table-responsive">
	      <table id="example" class="display table" style="min-width: 845px">
		<thead>
			<tr>
				
				<th>Şirket İsmi</th>
				<th>Şirket Kodu</th>
				<th>Cihaz Modeli</th>
				<th>Model Kodu</th>
				<th>Cinsi</th>
        <th>Cins Kodu</th>
        <th>Düzenle</th>
        <th>Sil</th>

			</tr>
		</thead>
		<tbody>
            <?php 
            
                $query = "SELECT * FROM cihaz_ekle";
                $select_code = mysqli_query($baglanti, $query);

                while($row = mysqli_fetch_assoc($select_code)){
                    $id = $row['id'];
                    $sirket_ismi = $row['sirket_ismi'];
                    $sirket_kod = $row['sirket_kod'];
                    $cihaz_modeli = $row['cihaz_modeli'];
                    $model_kod = $row['model_kod'];
                    $cinsi = $row['cinsi'];
                    $cins_kod = $row['cins_kod'];

                    echo "<tr>";
                    echo "<td>$sirket_ismi</td>";
                    echo "<td>$sirket_kod</td>";
                    echo "<td>$cihaz_modeli</td>";
                    echo "<td>$model_kod</td>";
                    echo "<td>$cinsi</td>";
                    echo "<td>$cins_kod</td>";

                    echo "<td><a href='edit_code.php?source=edit_user&edit_user=$id'><button type='button' class='btn btn-success'><i class='fa-solid fa-gear me-2'></i>Düzenle</button></a></td>";
                    echo "<td><a href='index.php?delete=$id'><button type='button' class='btn btn-danger'><i class='fa-solid fa-circle-exclamation me-2'></i>Sil</button></a></td>";
                    
                    echo "</tr>";
                }    
            ?>
            <?php 
                if(isset($_GET['delete'])){
                    $the_code_id = $_GET['delete'];
                    $query = "DELETE FROM cihaz_ekle WHERE id = {$the_code_id}";
                    $delete_query = mysqli_query($baglanti, $query);
                    ob_end_clean();
                    header("Location: ../panel_giris/index.php");
                    exit();
                  }
            ?>

		</tbody>
		<tfoot>
			<tr>
				<th>Şirket İsmi</th>
				<th>Şirket Kodu</th>
				<th>Cihaz Modeli</th>
				<th>Model Kodu</th>
				<th>Cinsi</th>
        <th>Cins Kodu</th>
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
  </div>-->
</div>

<script src="js/plugins/jquery.min.js"></script> 
<script src="js/plugins/swiper.min.js"></script> 
<script src="js/main.js"></script> 
<script src="js/forms.js"></script>

</body>
</html>
