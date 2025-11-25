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

  if(isset($_POST['not_ekle'])){
    $not_basligi = mysqli_real_escape_string($baglanti, $_POST['not_basligi']);
    $not_konusu = mysqli_real_escape_string($baglanti, $_POST['not_konusu']);
    $not_tarihi = mysqli_real_escape_string($baglanti, $_POST['not_tarihi']);
    $not_icerigi = mysqli_real_escape_string($baglanti, $_POST['not_icerigi']);

    $query = "INSERT INTO notes(not_basligi, not_konusu, not_tarihi, not_icerigi)";
    $query .= "VALUES( '{$not_basligi}', '{$not_konusu}', '{$not_tarihi}', '{$not_icerigi}')";
  
    $create_notes = mysqli_query($baglanti, $query);
    header("Location: ../panel_giris/index.php");

  
  }


?>
            
        
            <div class="container-fluid">
				
                <!-- row -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"><a href="../panel_giris/index.php" class="btn btn-primary btn-icon-xxs"><i class="fa-solid fa-house-chimney"></i> </a> Not Ekle</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-validation">
                                    <form class="needs-validation" novalidate method="post" >
                                        <div class="row">
                                            <div class="col-xl-6">
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01">Not Başlığı
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
														<input type="text" class="form-control" id="not_basligi" name="not_basligi"  required>
														<div class="invalid-feedback">
															Please enter a username.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom02">Not Konusu <span
                                                            class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="text" class="form-control" id="not_konusu" name="not_konusu"  required>
														<div class="invalid-feedback">
															Please enter a Email.
														</div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom03">Not Tarihi
                                                        <span class="date">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <input type="date" class="form-control" id="not_tarihi" name="not_tarihi"  required>
														<div class="invalid-feedback">
															Please enter a password.
														</div>
                                                    </div>
                                                </div>
                                            
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom10">Not İçeriği <span
                                                            class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-6">
                                                        <textarea class="form-control h-50" id="not_icerigi" name="not_icerigi"  rows="5" value="" required></textarea>
														<div class="invalid-feedback">
															Please enter a Suggestions.
														</div>
                                                    </div>
                                                </div>
                                                <button name="not_ekle" type="submit" class="btn btn-rounded btn-info"><span
                                                class="btn-icon-start text-info"><i class="fa fa-plus color-info"></i>
                                                </span>Not Ekle</button>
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


</body>
</html>

