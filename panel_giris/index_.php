<?php
include("../baglanti_sql.php");
if(isset($_GET["cikis"])){
	if($_GET["cikis"]=="kapat"){
		session_destroy();
		header("Location: ../admin_panel.php?du=2");
	}
}
$yazi="Bu sayfaya yetkisiz giriş yaptınız!...";
$session_gelen="A";
$get_gelen="B";
session_start();
if(isset($_GET["kont"])){
	if(isset($_SESSION["id"])){
$session_gelen=$_SESSION["id"];
	}
	$get_gelen=$_GET["kont"];
	
	if($session_gelen == $get_gelen){
		if(isset($_POST["kadi"]) && isset($_POST["sifre"])){
			$post_kadi=$_POST["kadi"];
			$post_sifre=$_POST["sifre"];
			$sql="SELECT * FROM kullanici where kuad='".$post_kadi."' and sifre='".$post_sifre."'";
$sorgu=mysqli_query($baglanti,$sql);
if($sonuc=mysqli_fetch_assoc($sorgu)){
		$yazi="Başarılı";
		$_SESSION["id"]=1;
		}else{
	    $yazi="hatalı giris";
		session_destroy();
		header("Location: ../admin_panel.php?du=0");
}
}
		
	}else{
		$yazi="hatalı giris";
		session_destroy();
		header("Location: ../admin_panel.php?du=1");
	}

}
if($_SESSION["id"] == 1){
	
	$yazi="devam";
}
?>
<html>
<head>
<meta charset="utf-8">
<title>Başlıksız Belge</title>
</head>
<?php echo $yazi; ?>
	
	<form>
		<button type="submit" name="cikis" value="kapat">KAPAT</button>	
	</form>
<body>
</body>
</html>