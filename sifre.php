<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>şifre</title>
	<?php
	
	function coz($say, $key){
			for($i=1; $i<=$say; $i++){
				
			$data = $key;
            $cipher = 'AES-128-ECB';
            $Anah = 'aa.2FK8SD35t68s.hT8sG21DmNWhh5';
            $key = openssl_decrypt($data, $cipher, $Anah);
				
			}
			return($key);
		}
	function sifre($say, $key){
			for($i=1; $i<=$say; $i++){
				
			$data = $key;
            $cipher = 'AES-128-ECB';
            $Anah = 'aa.2FK8SD35t68s.hT8sG21DmNWhh5';
            $key = openssl_encrypt($data, $cipher, $Anah);
				
			}
			return($key);
		}
	
	
	
	if(isset($_GET["c"])){
		$yazi=$_POST["sorguc"];
        $data = $yazi;
        $decoded = coz(3,$data);
		
	}
	
	else if(isset($_GET["s"])){
				$yazi=$_POST["sorgus"];
$data = $yazi;
$decoded1 = sifre(3,$data);
	}
	
	?>
	
</head>

<body>
	<form method="post" action="?c=1">
	<input type="text" name="sorguc" size="50">	
	<input type="text" name="cevapc" value="<?php echo $decoded; ?>">
	<button name="cevirc">çevir</button>
	</form>
	<form method="post" action="?s=1">
	<input type="text" name="sorgus">	
	<input type="text" name="cevaps" value="<?php echo $decoded1; ?>" size="50">
	<button name="cevirs">çevir</button>
	</form>
</body>
</html>