<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Yönlendiriliyorsunuz</title>
</head>

<body>
<?php
$servername = "localhost";
$database = "u0713942_3nesil";
$username = "u0713942_3nesil";
$password = "NetNet@26124653";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);
// Check connection
if($_GET){
    $pro = $_GET["gl"];
    $ip_gelen = $_SERVER["REMOTE_ADDR"];
    $kod = rand( 10000, 99999 ) . rand( 10000, 99999 );
    $pro_sonuc = "BOŞ";
    if($pro == "brsr001R0010524"){
        $pro_sonuc = "BROŞUR";
    }
    if($pro == "blnt0001R00.0524"){
        $pro_sonuc = "BLOKNOT";
    }
    
    $sql = "INSERT INTO `mail_list`(`ID`, `IP`, `promosyon`, `KOD`) VALUES (null,'".$ip_gelen."','".$pro_sonuc."',"$kod")";
if (mysqli_query($conn, $sql)) {
    header("Location: https://3nesil.com.tr");
}
    mysqli_close($conn);
}       
    
?>
</body>
</html>