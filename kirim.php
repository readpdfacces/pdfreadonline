<?php
if($_POST['kirim']){
	$admin = 'globalbooks50@gmail.com'; //ganti email dg email admin (email penerima pesan)
	
	$nama	= htmlentities($_POST['Name']);
	$email	= htmlentities($_POST['Email']);
	$judul	= htmlentities($_POST['Subject']);
	$pesan	= htmlentities($_POST['Message']);
	
	$pengirim	= 'Dari: '.$nama.' <'.$email.'>';
	
	if(mail($admin, $judul, $pesan, $pengirim)){
		echo 'SUCCESS: Your message has been successfully sent. <a href="./">Back</a>';
	}else{
		echo 'ERROR: Your message failed to send, please try again. <a href="contact">Back</a>';
	}
}else{
	header("Location: ./");
}
?>