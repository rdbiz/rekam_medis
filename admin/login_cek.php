<?php
	session_start();
	include "koneksi.php";
	$user = $_POST['txtuser'];
	$pass = $_POST['txtpass'];
	// $a="SELECT kd_user, username FROM login WHERE username = '$user' AND password=MD5('$pass')" or die (mysql_error());
	$a="SELECT * FROM login WHERE username = '$user'" or die (mysqli_error());
	$b = mysqli_query($koneksi, $a) or die(mysqli_error($koneksi));
	// $user_ada = mysqli_num_rows($b);
	$c = mysqli_fetch_assoc($b);
	
	// if($user_ada == '0'){
	if(isset($c)){
	if(password_verify($pass,$c['password'])) {
		echo "<script>alert('USER dan PASSWORD tidak cocok');</script>";
	}else{
		// $c = mysql_fetch_array($b);
		$_SESSION['kd_user'] = $c['kd_user'];
		$_SESSION['username'] = $c['username'];
		echo "<script>alert('LOGIN Berhasil');</script>";
	}
	}
	mysqli_close($koneksi);
		
?>
<meta http-equiv="refresh" content="1;URL= index.php" />