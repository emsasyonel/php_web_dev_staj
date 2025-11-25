<?php
//   Değişken tanımlamalar
$sql_sorgu = "";
$sifre_dongu = 1;
$islem = 0;



//    Şifre işlemleri

function sif_coz($say, $key){
			for($i=1; $i<=$say; $i++){				
			$data = $key;
            $cipher = 'AES-128-ECB';
            $Anah = 'aa.2FK8SD35t68s.hT8sG21DmNWhh5';
            $key = openssl_decrypt($data, $cipher, $Anah);				
			}
return($key);
}

function sif_yap($say, $key){
			for($i=1; $i<=$say; $i++){				
			$data = $key;
            $cipher = 'AES-128-ECB';
            $Anah = 'aa.2FK8SD35t68s.hT8sG21DmNWhh5';
            $key = openssl_encrypt($data, $cipher, $Anah);				
			}
return($key);
}

//   Fonksiyonlar tanımlamalar

function sql_getir($sorgu){
	$sql = $sorgu;
	$sorgu = mysqli_query($baglanti, $sql);
		if($sonuc = mysqli_fetch_assoc($sorgu)){
	
		}
return($sonuc);
}



//   POST işlemleri başlangıç





//   GET ilemleri başlangç




//   SQL işlemleri





?>