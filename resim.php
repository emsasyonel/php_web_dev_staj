<?php
function sif($say, $key){
      for($i=1; $i<=$say; $i++){            
      $data = $key;
$cipher = 'AES-128-ECB';
$Anah = 'aa.2FK8SD35t68s.hT8sG21DmNWhh5';
$key = openssl_encrypt($data, $cipher, $Anah);            
      }
      return($key);
}
if($_GET)
{
if(!$_GET["y"]==""){
$yazi=$_GET["y"];
$yazi=str_replace(" ", "+",$yazi);
$data = $yazi;
$cipher = 'AES-128-ECB';
$Anah = 'aa.2FK8SD35t68s.hT8sG21DmNWhh5';
$decoded = openssl_decrypt($data, $cipher, $Anah);
}

if(!$_GET["r"]==""){
$yazi=$_GET["r"];
$yazi=str_replace(" ", "+",$yazi);
$data = $yazi;
$cipher = 'AES-128-ECB';
$Anah = 'aa.2FK8SD35t68s.hT8sG21DmNWhh5';
$decoded = openssl_decrypt($data, $cipher, $Anah);
header ('Content-Type: image/png');
$im = @imagecreatetruecolor(90, 30)
      or die('GD2 görüntü akımı ilklendirilemedi');
$text_color = imagecolorallocate($im, 255, 255, 255);
imagestring($im, 5, 5, 5,  "* ".$decoded." *", $text_color);
imagepng($im);
imagedestroy($im);
}}
											
if($_POST)
{
//$guv=$_GET["guv"];
$gsKg=$_POST['gsk'];
$usermail=$_POST['useremail'];
$data = $gsKg;
$cipher = 'AES-128-ECB';
$AnahG = 'sd.Hfg52RHf69.XXXf5HLw337BD9HG';
$kont = openssl_decrypt($data, $cipher, $AnahG);
if($decoded==$gsKg)
{

$servername = "localhost";
$database = "u0713942_3nesil";
$username = "u0713942_3nesil";
$password = "NetNet@26124653";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);
// Check connection
if (!$conn) {
      die("Connection failed: " . mysqli_connect_error());
} 

if (!filter_var($usermail, FILTER_VALIDATE_EMAIL) === false)
{ 
$sql="SELECT * FROM mail_list where mail='".$usermail."'";
$sorgu=mysqli_query($conn,$sql);
if($sonuc=mysqli_fetch_assoc($sorgu))
{
      echo "<span class='mil-light'>Daha önce eklendi!</span>";
}
else{
      date_default_timezone_set('Etc/GMT-3');
      $IP_ADSRES = $_SERVER["REMOTE_ADDR"]."-".date('d.m.Y H:i:s');


$sql = "INSERT INTO `mail_list`(`id`, `mail`, `ip`, `kontrol`) VALUES (null,'".$usermail."','".$IP_ADSRES."','1')";
if (mysqli_query($conn, $sql)) {
      echo "<span class='mil-light'>bir şeyler ter gitti</span>";
} else {
      echo "<span class='mil-accent'>Güvenlik Kodu Hatalı</span>";
}}}
mysqli_close($conn);
}
else
{
echo "<span class='mil-accent'>Güvenlik Kodu Hatalı</span>";
}

}
?>