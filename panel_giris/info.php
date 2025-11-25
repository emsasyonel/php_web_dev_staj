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
<title>3.NESİL ADMİN INFO EKRANI</title>
</head>
<body>
        
<?php 

if(isset($_GET['edit_user'])){
  $the_product_id = $_GET['edit_user'];

  $query = "SELECT * FROM cihaz_takip WHERE id = $the_product_id";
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
  }
}
?>
            
        
            <div class="container-fluid">
				
                <!-- row -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"><a href="../panel_giris/index.php" class="btn btn-primary btn-icon-xxs"><i class="fa-solid fa-house-chimney"></i> </a>  Tüm Bilgiler</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-validation">
                                    <form class="needs-validation" novalidate >
                                        <div class="row">
                                            <div class="col-xl-6">
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01">Firma Adı
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
														<input type="text" class="form-control" id="validationCustom01" value="<?php echo $firma_adi ?>" required>
														<div class="invalid-feedback">
															Please enter a username.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom02">Seri Numarası <span
                                                            class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="validationCustom02" value="<?php echo $seri_numarasi ?>" required>
														<div class="invalid-feedback">
															Please enter a Email.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom03">T_NO
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="validationCustom03" value="<?php echo $t_no ?>" required>
														<div class="invalid-feedback">
															Please enter a password.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom04">Durum <span
                                                            class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="validationCustom03" value="<?php echo $durum ?>" required>
														<div class="invalid-feedback">
															Please enter a password.
														</div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-xl-6">
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom05">Marka
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="validationCustom06" value="<?php echo $marka ?>" required>
														<div class="invalid-feedback">
															Please enter a Currency.
														</div>
                                                    </div>
														<div class="invalid-feedback">
															Please select a one.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom06">Model
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="validationCustom06" value="<?php echo $model ?>" required>
														<div class="invalid-feedback">
															Please enter a Currency.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom11">Cins
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="validationCustom11" value="<?php echo $cins ?>" required>
														<div class="invalid-feedback">
															Please select a range.
														</div>
                                                    </div>
                                                </div>

                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom07">Özellik
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="validationCustom07"  value="<?php echo $ozellik ?>" required>
														<div class="invalid-feedback">
															Please enter a url.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom08">Tarih
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="validationCustom08" value="<?php echo $tarih ?>" required>
														<div class="invalid-feedback">
															Please enter a phone no.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom09">Genel Bilgi <span
                                                            class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="validationCustom09"  value="<?php echo $genel_bilgi ?>" required>
														<div class="invalid-feedback">
															Please enter a digits.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom10">Adres <span
                                                            class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <textarea class="form-control h-50" id="validationCustom04"  rows="5" value="" required><?php echo $adres ?></textarea>
														<div class="invalid-feedback">
															Please enter a Suggestions.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom11">Telefon
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="validationCustom11" value="<?php echo $telefon ?>" required>
														<div class="invalid-feedback">
															Please select a range.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom11">Link
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="validationCustom11" value="<?php echo $link ?>" required>
														<div class="invalid-feedback">
															Please select a range.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom11">Kullanım Klavuzu Adı
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="validationCustom11" value="<?php echo $dosya_adi ?>" required>
														<div class="invalid-feedback">
															Please select a range.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom11">Kullanım Klavuzu Yolu
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="validationCustom11" value="<?php echo $dosya_yolu ?>" required>
														<div class="invalid-feedback">
															Please select a range.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom11">Detay
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <textarea class="form-control h-50" id="validationCustom04"  rows="5" value="" required><?php echo $detay ?></textarea>
														<div class="invalid-feedback">
															Please enter a Suggestions.
														</div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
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
</script>

</body>
</html>

