<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Başlıksız Belge</title>
</head>

<body>
    
    <?php

if(!isset($_POST[""])){
    if(isset($_POST["first_name"])){

        use PHPMailer\PHPMailer\PHPMailer;
        use PHPMailer\PHPMailer\Exception;

require 'mailer/inc/Exception.php'; //Exception.php dosya yolu
require 'mailer/inc/PHPMailer.php'; //PHPMailer.php dosya yolu
require 'mailer/inc/SMTP.php'; //SMTP.php dosya yolu

$mail = new PHPMailer();
try {
 //Server settings
 $mail->CharSet = 'UTF-8';
 $mail->SMTPDebug = 0; // 0: debug kapalı, 1: debug açık
 $mail->isSMTP(); 
 $mail->Host = 'mail.3nesil.com.tr'; // SMTP sunucu adı
 $mail->SMTPAuth = true; // SMTP Doğrulama
 $mail->Username = 'deneme@3nesil.com.tr'; // SMTP kullanıcı adı
 $mail->Password = 'NetNet26124653'; // SMTP kullanıcısının şifresi
 $mail->SMTPSecure = 'tls'; // Şifreleme
 $mail->Port = 587; // SMTP Port
 $mail->setfrom('eposta@domain.uzantı', 'İletişim Formu'); // Gönderen adresi
 $mail->addAddress($_POST['email']);
 $mail->addReplyTo($_POST['email'], $_POST['first_name']);
 $mail->isHTML(true);
 $mail->Subject = 'İletişim Formu.';
 $mail->Body = $_POST['category'];
//Üçüncü taraf SMTP sunucusu ile barındırma sunucusu entegrasyonu için gerekebilir
$mail->SMTPOptions = array( 
'ssl' => array( 
'verify_peer' => false, 
'verify_peer_name' => false, 
'allow_self_signed' => true 
) 
);


 $mail->send();
 echo "Mesajınız için teşekkürler --> ".$_POST['email']."<br>";
} catch (Exception $e) {
 echo 'Mesajınız iletilemedi. Hata: ', $mail->ErrorInfo;
}
        
      
        
        
    }
}
?>
    
    
    <form method="POST">
        <input type="text" name="first_name">
        <textarea name="category"></textarea>
        <input type="email" name="email">
        <input type="submit" name="Gönder">
    </form>
    
    
    
</body>
</html>